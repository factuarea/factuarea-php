<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Request;

use Factuarea\Sdk\Custom\FactuareaClient;
use Factuarea\Sdk\Custom\Request\RawRequest;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Models\Components\Security;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** The API key only travels over `https://`, or over `http://` to this machine. */
final class BaseUrlTest extends TestCase
{
    /** @var list<array<string, mixed>> */
    private array $history = [];

    private function builtFor(string $url): Factuarea
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler([new Response(401, ['Content-Type' => 'application/json'], '{}')]));
        $stack->push(Middleware::history($this->history));

        return Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_x'))
            ->setClient(new Client(['handler' => $stack]))
            ->setServerUrl($url)
            ->build();
    }

    /** @return iterable<string, array{string}> */
    public static function refused(): iterable
    {
        yield 'plain http' => ['http://api.factuarea.com/v1'];
        yield 'private network' => ['http://192.168.1.10/v1'];
        yield 'name that only starts like the loopback' => ['http://127.0.0.1.example.test/v1'];
        yield 'loopback name as user information' => ['http://localhost@api.example.test/v1'];
        yield 'another scheme' => ['ftp://api.example.test/v1'];
        yield 'no scheme' => ['api.factuarea.com/v1'];
    }

    /** @return iterable<string, array{string}> */
    public static function accepted(): iterable
    {
        yield 'https' => ['https://staging.example.test/v1'];
        yield 'localhost' => ['http://localhost:8000/v1'];
        yield 'IPv4 loopback' => ['http://127.0.0.1:8000/v1'];
        yield 'IPv6 loopback' => ['http://[::1]:8000/v1'];
    }

    #[DataProvider('refused')]
    public function test_the_factory_refuses_the_address(string $url): void
    {
        $this->expectException(\InvalidArgumentException::class);

        FactuareaClient::create('fact_test_x', $url);
    }

    #[DataProvider('refused')]
    public function test_nothing_is_sent_to_the_address_by_a_client_built_by_hand(string $url): void
    {
        $sdk = $this->builtFor($url);

        foreach ([
            fn () => $sdk->account->publicApiV1AccountShow(),
            fn () => RawRequest::send($sdk, 'GET', '/me'),
        ] as $call) {
            try {
                $call();
                $this->fail('The address was accepted.');
            } catch (\InvalidArgumentException $refusedAddress) {
                $this->assertStringContainsString('https://', $refusedAddress->getMessage());
            }
        }

        $this->assertSame([], $this->history);
    }

    #[DataProvider('accepted')]
    public function test_the_address_is_accepted(string $url): void
    {
        $this->assertSame($url, rtrim(FactuareaClient::create('fact_test_x', $url.'/')->sdkConfiguration->getTemplatedServerUrl(), '/'));

        $sdk = $this->builtFor($url);
        RawRequest::send($sdk, 'GET', '/me');

        $this->assertCount(1, $this->history);
    }

    public function test_an_empty_address_means_the_default_one(): void
    {
        foreach ([null, ''] as $url) {
            $sdk = FactuareaClient::create('fact_test_x', $url);

            $this->assertSame(Factuarea::SERVERS[0], $sdk->sdkConfiguration->getTemplatedServerUrl());
        }
    }
}
