<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Crm;

use Factuarea\Sdk\Custom\Crm\CrmClient;
use Factuarea\Sdk\Custom\Crm\CrmPermissionException;
use Factuarea\Sdk\Custom\Crm\CrmUnconfirmedException;
use Factuarea\Sdk\Custom\Idempotency\IdempotencyClient;
use Factuarea\Sdk\Custom\Version\FactuareaVersionHook;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Models\Components\Security;
use Factuarea\Sdk\Utils\Retry\RetryConfigNone;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class CrmExampleTest extends TestCase
{
    private const ID = '019a4afd-5000-7000-8000-000000000001';

    /** @var list<array<string, mixed>> */
    private array $history = [];

    protected function setUp(): void
    {
        require_once dirname(__DIR__, 3).'/examples/crm.php';
    }

    public function test_included_example_lists_all_pages_without_reading_host_credentials_or_creating_an_effect(): void
    {
        $crm = $this->client([$this->page('opaque/+cursor=='), $this->page()]);

        self::assertSame([], iterator_to_array(\runFactuareaCrmExample($crm)));
        self::assertCount(2, $this->history);
        parse_str($this->history[1]['request']->getUri()->getQuery(), $query);
        self::assertSame('25', $query['limit']);
        self::assertSame('opaque/+cursor==', $query['cursor']);
        self::assertCount(2, $query);
        foreach ($this->history as $entry) {
            self::assertSame('GET', $entry['request']->getMethod());
            self::assertSame('/v1/crm/leads', $entry['request']->getUri()->getPath());
            self::assertSame('', $entry['request']->getHeaderLine('Idempotency-Key'));
            self::assertSame('Bearer fact_test_example_fixture', $entry['request']->getHeaderLine('Authorization'));
            self::assertSame(FactuareaVersionHook::DEFAULT_VERSION, $entry['request']->getHeaderLine('Factuarea-Version'));
        }
    }

    public function test_explicit_create_uses_the_persisted_original_key_and_yields_a_minimal_confirmed_receipt(): void
    {
        $crm = $this->client([$this->page(), $this->response([
            'data' => ['id' => self::ID, 'confirmed' => true, 'representation_available' => false],
        ], 201)]);

        self::assertSame([self::ID], iterator_to_array(\runFactuareaCrmExample($crm, 'create', 'original-example-intent')));
        self::assertCount(2, $this->history);
        $request = $this->history[1]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('original-example-intent', $request->getHeaderLine('Idempotency-Key'));
        self::assertSame(['name' => 'Sandbox SDK example'], json_decode((string) $request->getBody(), true));
    }

    public function test_create_without_an_original_key_is_rejected_before_any_http(): void
    {
        $crm = $this->client([]);
        try {
            iterator_to_array(\runFactuareaCrmExample($crm, 'create'));
            self::fail('The host must retain an original intent key before dispatch.');
        } catch (\RuntimeException $failure) {
            self::assertStringContainsString('Persist and configure', $failure->getMessage());
            self::assertSame([], $this->history);
        }
    }

    public function test_denial_on_a_later_page_stops_the_recipe_before_create(): void
    {
        $crm = $this->client([$this->page('next'), $this->failure(403, 'authorization_error', 'insufficient_scope')]);
        try {
            iterator_to_array(\runFactuareaCrmExample($crm, 'create', 'original-example-intent'));
            self::fail('A denied page must stop the recipe.');
        } catch (CrmPermissionException $failure) {
            self::assertSame(403, $failure->statusCode);
            self::assertSame('req_example_fixture', $failure->requestId);
            self::assertCount(2, $this->history);
            self::assertSame(['GET', 'GET'], array_map(static fn (array $entry): string => $entry['request']->getMethod(), $this->history));
        }
    }

    public function test_unconfirmed_create_is_not_retried_or_replaced_by_a_new_intent(): void
    {
        $crm = $this->client([$this->page(), $this->failure(500, 'api_error', 'internal_error')]);
        try {
            iterator_to_array(\runFactuareaCrmExample($crm, 'create', 'original-example-intent'));
            self::fail('An uncertain effect must propagate to the host for reconciliation.');
        } catch (CrmUnconfirmedException $failure) {
            self::assertTrue($failure->unconfirmed);
            self::assertCount(2, $this->history);
            self::assertSame('original-example-intent', $this->history[1]['request']->getHeaderLine('Idempotency-Key'));
        }
    }

    /** @param list<Response> $responses */
    private function client(array $responses): CrmClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));
        $sdk = Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_example_fixture'))
            ->setClient(new IdempotencyClient(new Client(['handler' => $stack])))
            ->setRetryConfig(new RetryConfigNone())
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return new CrmClient($sdk);
    }

    private function page(?string $cursor = null): Response
    {
        return $this->response(['data' => ['data' => [], 'next_cursor' => $cursor, 'has_more' => $cursor !== null]]);
    }

    private function failure(int $status, string $type, string $code): Response
    {
        return $this->response(['error' => ['type' => $type, 'code' => $code, 'message' => 'Synthetic failure', 'request_id' => 'req_example_fixture']], $status);
    }

    /** @param array<string, mixed> $body */
    private function response(array $body, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    }
}
