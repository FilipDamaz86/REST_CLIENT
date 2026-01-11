<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Unit\Http;

use Nyholm\Psr7\Request;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Rekrutacja\RestClient\Exception\RequestException;
use Rekrutacja\RestClient\Http\HttpClient;

class HttpClientTest extends TestCase
{
    private $mockClient;

    protected function setUp(): void
    {
        $this->mockClient = $this->createMock(ClientInterface::class);
    }

    public function testSendRequestSuccess(): void
    {
        $request = new Request('GET', 'http://example.com');
        $response = new Response(200, [], '{"success": true}');

        $this->mockClient
            ->expects($this->once())
            ->method('sendRequest')
            ->with($request)
            ->willReturn($response);

        $httpClient = new HttpClient($this->mockClient);
        $result = $httpClient->sendRequest($request);

        $this->assertSame(200, $result->getStatusCode());
        $this->assertSame('{"success": true}', $result->getBody()->getContents());
    }

    public function testSendRequestThrowsExceptionOnClientError(): void
    {
        $request = new Request('GET', 'http://example.com');
        $response = new Response(400, [], '{"error": "Bad Request"}');

        $this->mockClient
            ->expects($this->once())
            ->method('sendRequest')
            ->with($request)
            ->willReturn($response);

        $httpClient = new HttpClient($this->mockClient);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('HTTP request failed with status 400');

        try {
            $httpClient->sendRequest($request);
        } catch (RequestException $e) {
            $this->assertSame(400, $e->getStatusCode());
            $this->assertSame('{"error": "Bad Request"}', $e->getResponseBody());

            throw $e;
        }
    }

    public function testSendRequestThrowsExceptionOnServerError(): void
    {
        $request = new Request('GET', 'http://example.com');
        $response = new Response(500, [], '{"error": "Internal Server Error"}');

        $this->mockClient
            ->expects($this->once())
            ->method('sendRequest')
            ->with($request)
            ->willReturn($response);

        $httpClient = new HttpClient($this->mockClient);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('HTTP request failed with status 500');

        try {
            $httpClient->sendRequest($request);
        } catch (RequestException $e) {
            $this->assertSame(500, $e->getStatusCode());
            $this->assertSame('{"error": "Internal Server Error"}', $e->getResponseBody());

            throw $e;
        }
    }

    public function testSendRequestThrowsExceptionOnClientException(): void
    {
        $request = new Request('GET', 'http://example.com');
        $exception = new class () extends \Exception implements \Psr\Http\Client\ClientExceptionInterface {};

        $this->mockClient
            ->expects($this->once())
            ->method('sendRequest')
            ->with($request)
            ->willThrowException($exception);

        $httpClient = new HttpClient($this->mockClient);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('HTTP request failed:');

        $httpClient->sendRequest($request);
    }

    public function testResponseBodyIsRewoundAfterException(): void
    {
        $request = new Request('GET', 'http://example.com');
        $response = new Response(400, [], '{"error": "Bad Request"}');

        $this->mockClient
            ->expects($this->once())
            ->method('sendRequest')
            ->with($request)
            ->willReturn($response);

        $httpClient = new HttpClient($this->mockClient);

        try {
            $httpClient->sendRequest($request);
            $this->fail('Expected RequestException');
        } catch (RequestException $e) {
            $this->assertSame('{"error": "Bad Request"}', $response->getBody()->getContents());
        }
    }
}
