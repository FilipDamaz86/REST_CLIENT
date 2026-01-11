<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Unit\Resource;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Rekrutacja\RestClient\Auth\AuthenticatorInterface;
use Rekrutacja\RestClient\Http\HttpClientInterface;
use Rekrutacja\RestClient\Model\Producer;
use Rekrutacja\RestClient\Resource\ProducerResource;

class ProducerResourceTest extends TestCase
{
    private $httpClient;
    private $requestFactory;
    private $streamFactory;
    private $authenticator;
    private $baseUrl;

    protected function setUp(): void
    {
        $this->requestFactory = new Psr17Factory();
        $this->streamFactory = new Psr17Factory();
        $this->baseUrl = 'http://api.example.com';
    }

    public function testGetAllReturnsArrayOfProducers(): void
    {
        $responseData = [
            ['id' => 1, 'name' => 'Producer 1', 'description' => 'Description 1'],
            ['id' => 2, 'name' => 'Producer 2', 'description' => 'Description 2'],
        ];

        $response = new Response(200, [], json_encode($responseData));

        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->httpClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willReturn($response);

        $this->authenticator = $this->createMock(AuthenticatorInterface::class);
        $this->authenticator
            ->expects($this->once())
            ->method('authenticateRequest')
            ->willReturnCallback(function ($req) { return $req; });

        $resource = new ProducerResource(
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->authenticator,
            $this->baseUrl
        );

        $producers = $resource->getAll();

        $this->assertCount(2, $producers);
        $this->assertInstanceOf(Producer::class, $producers[0]);
        $this->assertSame(1, $producers[0]->getId());
        $this->assertSame('Producer 1', $producers[0]->getName());
        $this->assertSame(2, $producers[1]->getId());
        $this->assertSame('Producer 2', $producers[1]->getName());
    }

    public function testGetAllReturnsEmptyArrayWhenNoData(): void
    {
        $responseData = [];
        $response = new Response(200, [], json_encode($responseData));

        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->httpClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willReturn($response);

        $this->authenticator = $this->createMock(AuthenticatorInterface::class);
        $this->authenticator
            ->expects($this->once())
            ->method('authenticateRequest')
            ->willReturnCallback(function ($req) { return $req; });

        $resource = new ProducerResource(
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->authenticator,
            $this->baseUrl
        );

        $producers = $resource->getAll();
        $this->assertIsArray($producers);
        $this->assertEmpty($producers);
    }

    public function testGetAllHandlesMissingDataKey(): void
    {
        $responseData = [];
        $response = new Response(200, [], json_encode($responseData));

        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->httpClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willReturn($response);

        $this->authenticator = $this->createMock(AuthenticatorInterface::class);
        $this->authenticator
            ->expects($this->once())
            ->method('authenticateRequest')
            ->willReturnCallback(function ($req) { return $req; });

        $resource = new ProducerResource(
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->authenticator,
            $this->baseUrl
        );

        $producers = $resource->getAll();
        $this->assertIsArray($producers);
        $this->assertEmpty($producers);
    }

    public function testCreateOneReturnsProducerWithId(): void
    {
        $producer = new Producer('New Producer', 'New Description');
        $responseData = [
            'id' => 123,
            'name' => 'New Producer',
            'description' => 'New Description',
        ];

        $response = new Response(200, [], json_encode($responseData));

        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->httpClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willReturn($response);

        $this->authenticator = $this->createMock(AuthenticatorInterface::class);
        $this->authenticator
            ->expects($this->once())
            ->method('authenticateRequest')
            ->willReturnCallback(function ($req) { return $req; });

        $resource = new ProducerResource(
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->authenticator,
            $this->baseUrl
        );

        $created = $resource->createOne($producer);

        $this->assertInstanceOf(Producer::class, $created);
        $this->assertSame(123, $created->getId());
        $this->assertSame('New Producer', $created->getName());
        $this->assertSame('New Description', $created->getDescription());
    }

    public function testGetResourcePath(): void
    {
        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->authenticator = $this->createMock(AuthenticatorInterface::class);

        $resource = new ProducerResource(
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->authenticator,
            $this->baseUrl
        );

        $reflection = new \ReflectionClass($resource);
        $method = $reflection->getMethod('getResourcePath');
        $method->setAccessible(true);

        $this->assertSame('/shop_api/v1/producers', $method->invoke($resource));
    }
}
