<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Http;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Rekrutacja\RestClient\Exception\RequestException;

/**
 * PSR-18 compliant HTTP client implementation
 */
class HttpClient implements HttpClientInterface
{
    private $client;

    public function __construct(ClientInterface $client)
    {
        $this->client = $client;
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        try {
            $response = $this->client->sendRequest($request);
        } catch (\Psr\Http\Client\ClientExceptionInterface $e) {
            throw new RequestException(
                sprintf('HTTP request failed: %s', $e->getMessage()),
                0,
                null,
                $e
            );
        }

        $statusCode = $response->getStatusCode();

        if ($statusCode >= 400) {
            $responseBody = $response->getBody()->getContents();
            $response->getBody()->rewind();

            throw new RequestException(
                sprintf('HTTP request failed with status %d', $statusCode),
                $statusCode,
                $responseBody
            );
        }

        return $response;
    }
}
