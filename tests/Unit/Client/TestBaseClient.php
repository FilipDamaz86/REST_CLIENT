<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Tests\Unit\Client;

use Psr\Http\Message\ResponseInterface;
use Rekrutacja\RestClient\Client\BaseClient;

/**
 * Test implementation of BaseClient for testing purposes
 * Exposes protected methods as public for testing
 */
class TestBaseClient extends BaseClient
{
    public function testGet($path, array $queryParams = [])
    {
        return $this->get($path, $queryParams);
    }

    public function testPost($path, array $data)
    {
        return $this->post($path, $data);
    }

    public function testParseJsonResponse(ResponseInterface $response)
    {
        return $this->parseJsonResponse($response);
    }
}
