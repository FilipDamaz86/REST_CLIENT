<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Functional;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Rekrutacja\RestClient\Exception\RequestException;
use Rekrutacja\RestClient\Model\Producer;
use Rekrutacja\RestClient\RestClient;

/**
 * Functional tests for RestClient
 * These tests verify the complete flow of API interactions
 */
class RestClientFunctionalTest extends TestCase
{
    private $mockClient;
    private $factory;
    private $baseUrl;
    private $username;
    private $password;

    protected function setUp(): void
    {
        $this->mockClient = new MockClient();
        $this->factory = new Psr17Factory();
        $this->baseUrl = 'http://api.example.com';
        $this->username = 'testuser';
        $this->password = 'testpass';
    }

    public function testFullFlowGetAllProducers(): void
    {
        $producersResponse = new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([
                ['id' => 1, 'name' => 'Producer 1', 'description' => 'Desc 1'],
                ['id' => 2, 'name' => 'Producer 2', 'description' => 'Desc 2'],
            ])
        );

        $this->mockClient->addResponse($producersResponse);

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $producers = $client->producers()->getAll();

        $this->assertCount(2, $producers);
        $this->assertSame(1, $producers[0]->getId());
        $this->assertSame('Producer 1', $producers[0]->getName());
        $this->assertSame(2, $producers[1]->getId());
        $this->assertSame('Producer 2', $producers[1]->getName());

        $requests = $this->mockClient->getRequests();
        $this->assertCount(1, $requests);

        $producersRequest = $requests[0];
        $this->assertSame('GET', $producersRequest->getMethod());
        $this->assertStringContainsString('/shop_api/v1/producers', (string)$producersRequest->getUri());
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);
        $this->assertSame($expectedAuthHeader, $producersRequest->getHeaderLine('Authorization'));
    }

    public function testFullFlowCreateProducer(): void
    {
        $createResponse = new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([
                'id' => 123,
                'name' => 'New Producer',
                'description' => 'New Description',
            ])
        );

        $this->mockClient->addResponse($createResponse);

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $producer = new Producer('New Producer', 'New Description');
        $created = $client->producers()->createOne($producer);

        $this->assertSame(123, $created->getId());
        $this->assertSame('New Producer', $created->getName());
        $this->assertSame('New Description', $created->getDescription());

        $requests = $this->mockClient->getRequests();
        $this->assertCount(1, $requests);

        $createRequest = $requests[0];
        $this->assertSame('POST', $createRequest->getMethod());
        $this->assertStringContainsString('/shop_api/v1/producers', (string)$createRequest->getUri());
        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);
        $this->assertSame($expectedAuthHeader, $createRequest->getHeaderLine('Authorization'));

        $createBody = json_decode($createRequest->getBody()->getContents(), true);
        $this->assertSame('New Producer', $createBody['name']);
        $this->assertSame('New Description', $createBody['description']);
    }

    public function testAuthenticationFailure(): void
    {
        $errorResponse = new Response(
            401,
            ['Content-Type' => 'application/json'],
            json_encode(['error' => 'Invalid credentials'])
        );

        $this->mockClient->addResponse($errorResponse);

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $this->expectException(\Rekrutacja\RestClient\Exception\RequestException::class);

        $client->producers()->getAll();
    }

    public function testTokenCaching(): void
    {
        $producersResponse1 = new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([])
        );

        $producersResponse2 = new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([])
        );

        $this->mockClient->addResponse($producersResponse1);
        $this->mockClient->addResponse($producersResponse2);

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $client->producers()->getAll();

        $client->producers()->getAll();

        $requests = $this->mockClient->getRequests();
        $this->assertCount(2, $requests);

        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);
        foreach ($requests as $request) {
            $this->assertSame($expectedAuthHeader, $request->getHeaderLine('Authorization'));
        }
    }

    public function testApiErrorHandling(): void
    {
        $errorResponse = new Response(
            500,
            ['Content-Type' => 'application/json'],
            json_encode(['error' => 'Internal Server Error'])
        );

        $this->mockClient->addResponse($errorResponse);

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('HTTP request failed with status 500');

        try {
            $client->producers()->getAll();
        } catch (RequestException $e) {
            $this->assertSame(500, $e->getStatusCode());
            $this->assertStringContainsString('Internal Server Error', $e->getResponseBody() ?? '');

            throw $e;
        }
    }

    public function testMultipleOperationsReuseToken(): void
    {
        $getResponse = new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode([])
        );

        $createResponse = new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode(['id' => 1, 'name' => 'Test', 'description' => 'Test'])
        );

        $this->mockClient->addResponse($getResponse);
        $this->mockClient->addResponse($createResponse);

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            $this->baseUrl,
            $this->username,
            $this->password
        );

        $client->producers()->getAll();
        $client->producers()->createOne(new Producer('Test', 'Test'));

        $requests = $this->mockClient->getRequests();
        $this->assertCount(2, $requests);

        $expectedAuthHeader = 'Basic ' . base64_encode($this->username . ':' . $this->password);
        foreach ($requests as $request) {
            $this->assertSame($expectedAuthHeader, $request->getHeaderLine('Authorization'));
        }
    }
}
