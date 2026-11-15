<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Crm;

use Factuarea\Sdk\Custom\Idempotency\IdempotencyClient;
use Factuarea\Sdk\Custom\Version\FactuareaVersionHook;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Models\Components\Security;
use Factuarea\Sdk\Models\Errors\ErrorThrowable;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

/**
 * CRM operations GENERATED from the frozen contract (`spec/openapi.json`), called
 * with a mocked transport and no network. Nothing here is hand-written CRM: the
 * test discovers each generated method from the document (`x-speakeasy-group` is
 * the SDK property, the `operationId` the method) and fails while the CRM layer
 * has not been regenerated with `speakeasy run`.
 *
 * Covered: a read and a write hit the company-axis path
 * (`/companies/{company}/crm/...`, never a flat `/crm/...`), and a module or plan
 * error of the contract becomes the SDK typed exception.
 */
final class CrmGeneratedHttpTest extends TestCase
{
    private const COMPANY = '019e0000-0000-7000-8000-0000000000c0';

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /** @var array<string, array{method: string, path: string, group: string}>|null */
    private static ?array $crmOperations = null;

    /** @return array<string, array{method: string, path: string, group: string}> */
    private static function crmOperations(): array
    {
        if (self::$crmOperations !== null) {
            return self::$crmOperations;
        }
        $spec = json_decode((string) file_get_contents(__DIR__.'/../../spec/openapi.json'), true, 512, JSON_THROW_ON_ERROR);
        $ops = [];
        foreach ($spec['paths'] as $path => $methods) {
            if (! str_contains($path, '/crm/')) {
                continue;
            }
            foreach ($methods as $verb => $op) {
                if (! is_array($op) || ! isset($op['operationId'])) {
                    continue;
                }
                $ops[$op['operationId']] = [
                    'method' => strtoupper($verb),
                    'path' => $path,
                    'group' => $op['x-speakeasy-group'],
                ];
            }
        }

        return self::$crmOperations = $ops;
    }

    private function sdkWith(MockHandler $mock): Factuarea
    {
        $this->history = [];
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($this->history));
        $guzzle = new IdempotencyClient(new Client(['handler' => $stack]));

        $sdk = Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_secret123'))
            ->setClient($guzzle)
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return $sdk;
    }

    private function lastRequest(): RequestInterface
    {
        return $this->history[array_key_last($this->history)]['request'];
    }

    /** Locates the generated method of an operation: group property + method named as the operationId. */
    private function generatedMethod(Factuarea $sdk, string $operationId): array
    {
        $group = self::crmOperations()[$operationId]['group'];
        $this->assertTrue(
            property_exists($sdk, $group) || isset($sdk->{$group}),
            "The SDK has no generated group `{$group}` for {$operationId}: regenerate the CRM layer.",
        );
        $target = $sdk->{$group};
        foreach ((new ReflectionClass($target))->getMethods(ReflectionMethod::IS_PUBLIC) as $m) {
            if (strcasecmp($m->getName(), $operationId) === 0) {
                return [$target, $m];
            }
        }
        $this->fail("`{$group}` has no generated method for {$operationId}: regenerate the CRM layer.");
    }

    /** Builds a value for a typed parameter using only what the generated signature requires. */
    private function valueFor(ReflectionNamedType $type, string $name): mixed
    {
        $t = $type->getName();
        if ($t === 'string') {
            return $name === 'company' ? self::COMPANY : (str_contains(strtolower($name), 'idempotency') ? 'crm-test-key-0001' : 'x');
        }
        if ($t === 'int') {
            return 1;
        }
        if ($t === 'bool') {
            return true;
        }
        if ($t === 'float') {
            return 1.0;
        }
        if ($t === 'array') {
            return [];
        }
        if (enum_exists($t)) {
            return $t::cases()[0];
        }
        if (class_exists($t)) {
            return $this->instance($t);
        }
        $this->fail("Cannot build an argument of type {$t} for `{$name}`.");
    }

    private function instance(string $class): object
    {
        $ctor = (new ReflectionClass($class))->getConstructor();
        $args = [];
        foreach ($ctor?->getParameters() ?? [] as $p) {
            if ($p->isDefaultValueAvailable() || $p->allowsNull()) {
                continue;
            }
            $args[$p->getName()] = $this->valueFor($p->getType(), $p->getName());
        }

        return new $class(...$args);
    }

    /** Calls the generated method with the company, an idempotency key when it asks for one, and the required body/request. */
    private function call(Factuarea $sdk, string $operationId): mixed
    {
        [$target, $method] = $this->generatedMethod($sdk, $operationId);
        $args = [];
        foreach ($method->getParameters() as $p) {
            if ($p->getName() === 'company') {
                $args['company'] = self::COMPANY;
            } elseif ($p->getName() === 'idempotencyKey' && ! $p->isOptional()) {
                $args['idempotencyKey'] = 'crm-test-key-0001';
            } elseif (! $p->isOptional()) {
                $args[$p->getName()] = $this->valueFor($p->getType(), $p->getName());
            }
        }

        return $method->invokeArgs($target, $args);
    }

    /** @return array<string, array{string}> */
    public static function readAndWrite(): array
    {
        return [
            'read: access context' => ['crmGetCrmAccessContext'],
            'write: create lead' => ['crmCreateLead'],
        ];
    }

    #[DataProvider('readAndWrite')]
    public function test_a_generated_crm_operation_calls_the_company_axis_path(string $operationId): void
    {
        $op = self::crmOperations()[$operationId];
        $sdk = $this->sdkWith(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"data":{}}'),
        ]));

        try {
            $this->call($sdk, $operationId);
        } catch (\Throwable $e) {
            // The mocked body may not satisfy the response model: only the wire matters here.
            $this->assertNotEmpty($this->history, "{$operationId} never reached the transport: ".$e->getMessage());
        }

        $request = $this->lastRequest();
        $this->assertSame($op['method'], $request->getMethod());
        $expected = str_replace('{company}', self::COMPANY, $op['path']);
        $this->assertStringEndsWith($expected, $request->getUri()->getPath());
        $this->assertStringStartsNotWith('/crm', $request->getUri()->getPath());
        $this->assertStringNotContainsString('/v1/crm/', $request->getUri()->getPath());
    }

    /** @return array<string, array{int, string, string}> */
    public static function moduleAndPlanErrors(): array
    {
        return [
            'plan' => [403, 'feature_not_available_in_plan', 'crmGetCrmAccessContext'],
            'sandbox' => [403, 'module_not_available_in_sandbox', 'crmCreateLead'],
            'unreleased' => [404, 'resource_not_found', 'crmGetCrmAccessContext'],
        ];
    }

    #[DataProvider('moduleAndPlanErrors')]
    public function test_a_module_or_plan_error_of_the_contract_is_the_typed_exception(int $status, string $code, string $operationId): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response($status, ['Content-Type' => 'application/json'], (string) json_encode(['error' => [
                'type' => 'permission_error',
                'code' => $code,
                'message' => 'Not available.',
                'request_id' => 'req_crm_1',
            ]])),
        ]));

        try {
            $this->call($sdk, $operationId);
            $this->fail('Expected the typed ErrorThrowable.');
        } catch (ErrorThrowable $e) {
            $this->assertSame($code, $e->container->error->code);
            $this->assertSame('req_crm_1', $e->container->error->requestId);
        }
    }

    public function test_every_crm_operation_of_the_document_has_a_generated_method(): void
    {
        $sdk = $this->sdkWith(new MockHandler([]));
        $this->assertCount(408, self::crmOperations());
        foreach (array_keys(self::crmOperations()) as $operationId) {
            $this->generatedMethod($sdk, $operationId);
        }
    }
}
