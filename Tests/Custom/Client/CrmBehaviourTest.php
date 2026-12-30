<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Client;

use Factuarea\Sdk\Custom\Idempotency\IdempotencyClient;
use Factuarea\Sdk\Custom\Request\RequestOverridesClient;
use Factuarea\Sdk\Custom\Version\FactuareaVersionHook;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Components\Security;
use Factuarea\Sdk\Models\Operations;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Throwable;

/**
 * What the overlays of `.speakeasy/overlays/` give to the CRM operations: the
 * credential of the client, no automatic retries, time zones as text and the
 * published names that the CRM schemas compete for. Mocked Guzzle transport, as
 * in {@see HttpBehaviourTest}: no real network.
 */
final class CrmBehaviourTest extends TestCase
{
    private const COMPANY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a01';

    private const COMPANY_PATH = '/v1/companies/'.self::COMPANY;

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /** Client assembled as {@see \Factuarea\Sdk\Custom\FactuareaClient} does, over the mocked transport. */
    private function sdkWith(Response|Throwable ...$answers): Factuarea
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($answers));
        $stack->push(Middleware::history($this->history));

        $sdk = Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_secret123'))
            ->setClient(new RequestOverridesClient(new IdempotencyClient(new Client(['handler' => $stack]))))
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return $sdk;
    }

    /** @param array<string, mixed> $body */
    private static function json(int $status, array $body): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($body));
    }

    private static function failure(int $status): Response
    {
        return self::json($status, ['error' => [
            'type' => $status < 500 ? 'invalid_request_error' : 'api_error',
            'code' => $status < 500 ? 'parameter_invalid' : 'internal_error',
            'message' => 'Rejected.',
            'request_id' => 'req_abc123',
        ]]);
    }

    private static function call(): Components\CrmCreateCrmActivityRequest
    {
        return new Components\CrmCreateCrmActivityRequest(
            type: Components\CrmCreateCrmActivityRequestType::Call,
            title: 'First call',
            target: new Components\CrmCreateCrmActivityRequestTarget(
                type: Components\CrmCreateCrmActivityRequestTargetType::Contact,
                id: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8c01',
            ),
            timezone: 'Europe/Madrid',
        );
    }

    /** @param list<string> $ids */
    private static function opportunities(array $ids, ?string $next): Response
    {
        // The API always sends these keys, `null` when the value is empty or cannot be read.
        $empty = array_fill_keys([
            'override_reason', 'next_step', 'close_reason', 'contact_id', 'contact_person_id', 'pipeline_id',
            'stage_id', 'team_id', 'loss_reason_id', 'owner_id', 'amount', 'weighted_value', 'probability',
            'probability_override', 'currency', 'expected_close', 'closed_at', 'stage_changed_at', 'participants',
            'playbook_answers', 'history', 'related',
        ], null);

        return self::json(200, ['data' => [
            'items' => array_map(static fn (string $id): array => ['id' => $id, 'version' => 1, 'status' => 'open', 'title' => 'Fleet renewal'] + $empty, $ids),
            'next_cursor' => $next,
            'limit' => 1,
            'authorized_count' => 2,
            'open_count' => 2,
            'won_count' => 0,
            'lost_count' => 0,
        ]]);
    }

    public function test_the_opportunities_are_read_page_by_page_with_the_key_of_the_client(): void
    {
        $first = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8d01';
        $second = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8d02';
        $sdk = $this->sdkWith(self::opportunities([$first], 'cursor-2'), self::opportunities([$second], null));

        $read = [];
        $cursor = null;
        do {
            $page = $sdk->crmOpportunities->crmListOpportunities(
                new Operations\CrmListOpportunitiesRequest(company: self::COMPANY, cursor: $cursor, limit: 1),
            )->object?->data;
            foreach ($page->items ?? [] as $opportunity) {
                $read[] = $opportunity->id;
            }
            $cursor = $page?->nextCursor;
        } while ($cursor !== null);

        $this->assertSame([$first, $second], $read);
        $this->assertSame(self::COMPANY_PATH.'/crm/opportunity', $this->history[0]['request']->getUri()->getPath());
        $this->assertStringContainsString('cursor=cursor-2', $this->history[1]['request']->getUri()->getQuery());
        $this->assertSame('Bearer fact_test_secret123', $this->history[1]['request']->getHeaderLine('Authorization'));
    }

    public function test_the_credential_context_travels_with_the_oauth_token_it_is_given(): void
    {
        $sdk = $this->sdkWith(self::failure(403));

        try {
            $sdk->crmCredentialContext->crmGetOAuthCredentialContext(
                new Operations\CrmGetOAuthCredentialContextSecurity(oAuth2: 'oauth-access-token'),
                self::COMPANY,
            );
        } catch (Throwable) {
            // Only the outgoing credential matters here.
        }

        $this->assertSame('Bearer oauth-access-token', $this->history[0]['request']->getHeaderLine('Authorization'));
    }

    public function test_a_time_zone_is_sent_as_text_and_the_idempotency_key_is_automatic(): void
    {
        $sdk = $this->sdkWith(self::failure(422));

        try {
            $sdk->crmActivities->crmCreateCrmActivity(self::call(), self::COMPANY);
        } catch (Throwable) {
            // Only the outgoing request matters here.
        }

        $request = $this->history[0]['request'];
        $body = json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Europe/Madrid', $body['timezone']);
        $this->assertNotSame('', $request->getHeaderLine('Idempotency-Key'));
    }

    /** @return array<string, array{Response|ConnectException}> */
    public static function outages(): array
    {
        return [
            'too many requests' => [self::failure(429)],
            'server error' => [self::failure(503)],
            'dropped connection' => [new ConnectException('reset', new Request('POST', 'https://api.factuarea.com/v1'))],
        ];
    }

    #[DataProvider('outages')]
    public function test_a_crm_write_is_sent_once(Response|ConnectException $outage): void
    {
        $sdk = $this->sdkWith($outage, self::failure(422));

        try {
            $sdk->crmActivities->crmCreateCrmActivity(self::call(), self::COMPANY);
            $this->fail('Expected the first answer to be raised.');
        } catch (Throwable $e) {
            $this->assertCount(1, $this->history, $e->getMessage());
        }
    }

    public function test_the_other_operations_still_retry_a_dropped_connection(): void
    {
        $sdk = $this->sdkWith(
            new ConnectException('reset', new Request('GET', 'https://api.factuarea.com/v1')),
            self::failure(422),
        );

        try {
            $sdk->companyActivities->publicApiV1CompanyActivitiesList(self::COMPANY);
        } catch (Throwable) {
            // The second answer ends the call.
        }

        $this->assertCount(2, $this->history);
    }

    /**
     * Enums have no public method, so `published-signatures.txt` does not cover them.
     *
     * @return array<string, array{class-string}>
     */
    public static function contestedEnums(): array
    {
        $names = [];
        foreach ([
            Components\BlockedReasonEnum::class,
            Components\BlockerEnum::class,
            Components\BoardStatus::class,
            Components\Coverage::class,
            Components\DocumentType::class,
            Components\ErrorCode::class,
            Components\GroupEnum::class,
            Components\ItemStatus::class,
            Components\PreviousStatus::class,
            Components\StageEnum::class,
            Components\TargetKind::class,
            Operations\EntityType::class,
            Operations\Mode::class,
            Operations\SortOrder::class,
            Operations\SourceType::class,
            Operations\Type::class,
        ] as $name) {
            $names[$name] = [$name];
        }

        return $names;
    }

    /** @param class-string $name */
    #[DataProvider('contestedEnums')]
    public function test_a_published_enum_keeps_its_name(string $name): void
    {
        $this->assertTrue(enum_exists($name), "$name was renamed: title the new schema in keep-published-model-names.yaml");
    }
}
