<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Request;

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
use Psr\Http\Message\RequestInterface;

/**
 * A value supplied by the caller is data of ONE path segment: it never changes
 * the resource, the company or the route called.
 *
 * The cases go through generated methods on purpose: they also fail if a
 * regeneration drops the hand edit of `Utils\PathParameters`, or encodes a
 * value twice.
 */
final class PathParameterTest extends TestCase
{
    private const COMPANY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a01';

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    private function sdk(): Factuarea
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler([new Response(200, ['Content-Type' => 'application/json'], '{}')]));
        $stack->push(Middleware::history($this->history));

        return Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_x'))
            ->setClient(new Client(['handler' => $stack]))
            ->build();
    }

    /** Runs a call whose response is irrelevant: only the outgoing request is measured. */
    private function sentBy(callable $call): RequestInterface
    {
        try {
            $call();
        } catch (\InvalidArgumentException $refused) {
            throw $refused;
        } catch (\Throwable) {
        }

        $this->assertCount(1, $this->history);

        return $this->history[0]['request'];
    }

    /** @return iterable<string, array{string, string}> */
    public static function values(): iterable
    {
        yield 'a UUID travels as is' => ['019e0000-0000-7000-8000-000000000001', '019e0000-0000-7000-8000-000000000001'];
        yield 'dots inside a value' => ['invoice.created', 'invoice.created'];
        yield 'slash, spaces and accents' => ['F-2026/001 año ñ', 'F-2026%2F001%20a%C3%B1o%20%C3%B1'];
        yield 'query and fragment marks' => ['a?limit=1#b', 'a%3Flimit%3D1%23b'];
        yield 'a percent sign is encoded once' => ['100%2e', '100%252e'];
        yield 'another resource' => ['../contacts', '..%2Fcontacts'];
        yield 'another company' => ['../../OTHER/invoices', '..%2F..%2FOTHER%2Finvoices'];
    }

    #[DataProvider('values')]
    public function test_a_value_fills_exactly_one_segment(string $value, string $segment): void
    {
        $sdk = $this->sdk();

        $request = $this->sentBy(fn () => $sdk->invoices->publicApiV1InvoicesShow(self::COMPANY, $value));

        $this->assertSame('/v1/companies/'.self::COMPANY.'/invoices/'.$segment, $request->getUri()->getPath());
        $this->assertSame('', $request->getUri()->getQuery());
        $this->assertSame('', $request->getUri()->getFragment());
    }

    /** @return iterable<string, array{string}> */
    public static function refused(): iterable
    {
        yield 'empty' => [''];
        yield 'current segment' => ['.'];
        yield 'parent segment' => ['..'];
    }

    #[DataProvider('refused')]
    public function test_a_value_that_cannot_be_a_segment_is_refused_without_sending(string $value): void
    {
        $sdk = $this->sdk();

        foreach ([
            fn () => $sdk->invoices->publicApiV1InvoicesShow(self::COMPANY, $value),
            fn () => $sdk->invoices->publicApiV1InvoicesShow($value, 'invoice-1'),
            fn () => $sdk->contacts->publicApiV1ContactsDelete(self::COMPANY, $value, 'idem-1'),
            fn () => RawRequest::send($sdk, 'DELETE', '/companies/{company}/invoices/{invoice}', [], ['company' => self::COMPANY, 'invoice' => $value]),
        ] as $call) {
            try {
                $call();
                $this->fail('The value was accepted.');
            } catch (\InvalidArgumentException $refused) {
                $this->assertStringContainsString('path parameter', $refused->getMessage());
            }
        }

        $this->assertSame([], $this->history);
    }

    public function test_raw_request_encodes_its_placeholders(): void
    {
        $sdk = $this->sdk();

        $request = $this->sentBy(fn () => RawRequest::send($sdk, 'GET', '/companies/{company}/pdf-templates/{template}', [], ['company' => self::COMPANY, 'template' => '../a b']));

        $this->assertSame('/v1/companies/'.self::COMPANY.'/pdf-templates/..%2Fa%20b', $request->getUri()->getPath());
    }

    /** @return iterable<string, array{string}> */
    public static function climbingPaths(): iterable
    {
        yield 'parent at the end' => ['/companies/c/tasks/t/comments/..'];
        yield 'parent in the middle' => ['/companies/c/invoices/../../other/invoices'];
        yield 'current' => ['/companies/c/invoices/.'];
        yield 'before a query' => ['/companies/c/invoices/..?limit=1'];
        yield 'encoded dots' => ['/companies/c/tasks/t/comments/%2E%2e'];
    }

    #[DataProvider('climbingPaths')]
    public function test_raw_request_refuses_dot_segments_written_into_the_path(string $path): void
    {
        $sdk = $this->sdk();

        try {
            RawRequest::send($sdk, 'DELETE', $path);
            $this->fail('The path was accepted.');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }

    public function test_raw_request_leaves_dots_of_a_query_string_alone(): void
    {
        $sdk = $this->sdk();

        $request = $this->sentBy(fn () => RawRequest::send($sdk, 'GET', '/companies/c/invoices?search=../x'));

        $this->assertSame('/v1/companies/c/invoices', $request->getUri()->getPath());
    }
}
