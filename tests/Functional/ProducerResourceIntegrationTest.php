<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Functional;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Rekrutacja\RestClient\Model\Producer;
use Rekrutacja\RestClient\RestClient;

/**
 * Integration tests for ProducerResource
 * Tests the complete integration between all components
 */
class ProducerResourceIntegrationTest extends TestCase
{
    private $mockClient;
    private $factory;

    protected function setUp(): void
    {
        $this->mockClient = new MockClient();
        $this->factory = new Psr17Factory();
    }

    public function testGetAllWithRealisticApiResponse(): void
    {
        $this->mockClient->addResponse(
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                json_encode([
                    [
                        'id' => 1,
                        'name' => 'Sony',
                        'description' => 'Japanese electronics company',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Samsung',
                        'description' => 'South Korean conglomerate',
                    ],
                ])
            )
        );

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            'http://api.test.com',
            'user',
            'pass'
        );

        $producers = $client->producers()->getAll();

        $this->assertCount(2, $producers);
        $this->assertInstanceOf(Producer::class, $producers[0]);
        $this->assertSame('Sony', $producers[0]->getName());
        $this->assertSame('Samsung', $producers[1]->getName());
    }

    public function testCreateOneWithRealisticApiResponse(): void
    {
        $this->mockClient->addResponse(
            new Response(
                201,
                ['Content-Type' => 'application/json'],
                json_encode([
                    'id' => 42,
                    'name' => 'Apple Inc.',
                    'description' => 'American technology company',
                ])
            )
        );

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            'http://api.test.com',
            'user',
            'pass'
        );

        $producer = new Producer('Apple Inc.', 'American technology company');
        $created = $client->producers()->createOne($producer);

        $this->assertSame(42, $created->getId());
        $this->assertSame('Apple Inc.', $created->getName());
        $this->assertSame('American technology company', $created->getDescription());
    }

    public function testCreateOneWithoutDescription(): void
    {
        $this->mockClient->addResponse(
            new Response(
                201,
                ['Content-Type' => 'application/json'],
                json_encode([
                    'id' => 99,
                    'name' => 'Microsoft',
                ])
            )
        );

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            'http://api.test.com',
            'user',
            'pass'
        );

        $producer = new Producer('Microsoft');
        $created = $client->producers()->createOne($producer);

        $this->assertSame(99, $created->getId());
        $this->assertSame('Microsoft', $created->getName());
        $this->assertNull($created->getDescription());

        $requests = $this->mockClient->getRequests();
        $createRequest = $requests[0];
        $body = json_decode($createRequest->getBody()->getContents(), true);
        $this->assertArrayNotHasKey('description', $body);
        $this->assertSame('Microsoft', $body['name']);
    }

    public function testErrorResponseHandling(): void
    {
        $this->mockClient->addResponse(
            new Response(
                422,
                ['Content-Type' => 'application/json'],
                json_encode([
                    'error' => 'Validation failed',
                    'details' => [
                        'name' => ['The name field is required.'],
                    ],
                ])
            )
        );

        $client = RestClient::create(
            $this->mockClient,
            $this->factory,
            $this->factory,
            'http://api.test.com',
            'user',
            'pass'
        );

        $this->expectException(\Rekrutacja\RestClient\Exception\RequestException::class);
        $this->expectExceptionMessage('HTTP request failed with status 422');

        $producer = new Producer(''); // Empty name should cause validation error
        $client->producers()->createOne($producer);
    }
}
