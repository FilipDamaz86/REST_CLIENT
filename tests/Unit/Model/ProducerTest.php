<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use Rekrutacja\RestClient\Model\Producer;

class ProducerTest extends TestCase
{
    public function testCreateProducerWithAllFields(): void
    {
        $producer = new Producer('Test Producer', 'Test Description', 1);

        $this->assertSame(1, $producer->getId());
        $this->assertSame('Test Producer', $producer->getName());
        $this->assertSame('Test Description', $producer->getDescription());
    }

    public function testCreateProducerWithoutId(): void
    {
        $producer = new Producer('Test Producer', 'Test Description');

        $this->assertNull($producer->getId());
        $this->assertSame('Test Producer', $producer->getName());
        $this->assertSame('Test Description', $producer->getDescription());
    }

    public function testCreateProducerWithoutDescription(): void
    {
        $producer = new Producer('Test Producer', null, 1);

        $this->assertSame(1, $producer->getId());
        $this->assertSame('Test Producer', $producer->getName());
        $this->assertNull($producer->getDescription());
    }

    public function testToArrayWithAllFields(): void
    {
        $producer = new Producer('Test Producer', 'Test Description', 1);
        $array = $producer->toArray();

        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('description', $array);
        $this->assertSame('Test Producer', $array['name']);
        $this->assertSame('Test Description', $array['description']);
        $this->assertArrayNotHasKey('id', $array);
    }

    public function testToArrayWithoutDescription(): void
    {
        $producer = new Producer('Test Producer', null);
        $array = $producer->toArray();

        $this->assertArrayHasKey('name', $array);
        $this->assertArrayNotHasKey('description', $array);
        $this->assertSame('Test Producer', $array['name']);
    }

    public function testFromArrayWithAllFields(): void
    {
        $data = [
            'id' => 1,
            'name' => 'Test Producer',
            'description' => 'Test Description',
        ];

        $producer = Producer::fromArray($data);

        $this->assertSame(1, $producer->getId());
        $this->assertSame('Test Producer', $producer->getName());
        $this->assertSame('Test Description', $producer->getDescription());
    }

    public function testFromArrayWithoutOptionalFields(): void
    {
        $data = [
            'name' => 'Test Producer',
        ];

        $producer = Producer::fromArray($data);

        $this->assertNull($producer->getId());
        $this->assertSame('Test Producer', $producer->getName());
        $this->assertNull($producer->getDescription());
    }

    public function testFromArrayWithEmptyDescription(): void
    {
        $data = [
            'id' => 1,
            'name' => 'Test Producer',
            'description' => null,
        ];

        $producer = Producer::fromArray($data);

        $this->assertSame(1, $producer->getId());
        $this->assertSame('Test Producer', $producer->getName());
        $this->assertNull($producer->getDescription());
    }
}
