<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Unit\Auth;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Request;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Rekrutacja\RestClient\Auth\BasicAuthenticator;
use Rekrutacja\RestClient\Http\HttpClientInterface;

class BasicAuthenticatorTest extends TestCase
{
    private RequestFactoryInterface $requestFactory;
    private StreamFactoryInterface $streamFactory;
    private string $baseUrl;
    private string $username;
    private string $password;

    protected function setUp(): void
    {
        $this->requestFactory = new Psr17Factory();
        $this->streamFactory = new Psr17Factory();
        $this->baseUrl = 'http://api.example.com';
        $this->username = 'testuser';
        $this->password = 'testpass';
    }

    public function testAuthenticateSuccess(): void
    {
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);

        $httpClient = $this->createMock(HttpClientInterface::class);
        $authenticator = new BasicAuthenticator(
            $httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $result = $authenticator->authenticate();
        $this->assertSame($expectedAuthHeader, $result);
    }

    public function testAuthenticateReturnsConsistentHeader(): void
    {
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);

        $httpClient = $this->createMock(HttpClientInterface::class);
        $authenticator = new BasicAuthenticator(
            $httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $result1 = $authenticator->authenticate();
        $this->assertSame($expectedAuthHeader, $result1);

        $result2 = $authenticator->authenticate();
        $this->assertSame($expectedAuthHeader, $result2);
    }

    public function testAuthenticateAlwaysSucceeds(): void
    {
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);

        $httpClient = $this->createMock(HttpClientInterface::class);
        $authenticator = new BasicAuthenticator(
            $httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $result = $authenticator->authenticate();
        $this->assertSame($expectedAuthHeader, $result);
    }

    public function testAuthenticateDoesNotMakeHttpRequest(): void
    {
        $httpClient = $this->createMock(HttpClientInterface::class);
        $httpClient
            ->expects($this->never())
            ->method('sendRequest');

        $authenticator = new BasicAuthenticator(
            $httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $result = $authenticator->authenticate();
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);
        $this->assertSame($expectedAuthHeader, $result);
    }

    public function testAuthenticateRequestAddsAuthorizationHeader(): void
    {
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);

        $httpClient = $this->createMock(HttpClientInterface::class);
        $authenticator = new BasicAuthenticator(
            $httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $request = new Request('GET', 'http://api.example.com/api/resource');
        $authenticatedRequest = $authenticator->authenticateRequest($request);

        $this->assertSame($expectedAuthHeader, $authenticatedRequest->getHeaderLine('Authorization'));
    }

    public function testAuthenticateRequestPreservesOriginalRequest(): void
    {
        $httpClient = $this->createMock(HttpClientInterface::class);
        $authenticator = new BasicAuthenticator(
            $httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $originalRequest = new Request('GET', 'http://api.example.com/api/resource');
        $authenticatedRequest = $authenticator->authenticateRequest($originalRequest);

        $this->assertSame('GET', $authenticatedRequest->getMethod());
        $this->assertSame('http://api.example.com/api/resource', (string)$authenticatedRequest->getUri());

        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);
        $this->assertSame($expectedAuthHeader, $authenticatedRequest->getHeaderLine('Authorization'));
    }
}
