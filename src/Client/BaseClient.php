<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Client;

use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Rekrutacja\RestClient\Auth\AuthenticatorInterface;
use Rekrutacja\RestClient\Http\HttpClientInterface;

/**
 * Base client class providing common functionality for API clients
 */
abstract class BaseClient
{
    protected $httpClient;
    protected $requestFactory;
    protected $streamFactory;
    protected $authenticator;
    protected $baseUrl;

    public function __construct(
        HttpClientInterface $httpClient,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        AuthenticatorInterface $authenticator,
        string $baseUrl
    ) {
        $this->httpClient = $httpClient;
        $this->requestFactory = $requestFactory;
        $this->streamFactory = $streamFactory;
        $this->authenticator = $authenticator;
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * Create and send authenticated GET request
     *
     * @param string $path
     * @param array $queryParams
     * @return ResponseInterface
     */
    protected function get(string $path, array $queryParams = []): ResponseInterface
    {
        $uri = $this->baseUrl . $path;
        if (! empty($queryParams)) {
            $uri .= '?' . http_build_query($queryParams);
        }

        $request = $this->requestFactory->createRequest('GET', $uri)
            ->withHeader('Content-Type', 'application/json');

        $request = $this->authenticator->authenticateRequest($request);

        return $this->httpClient->sendRequest($request);
    }

    /**
     * Create and send authenticated POST request
     *
     * @param string $path
     * @param array $data
     * @return ResponseInterface
     */
    protected function post(string $path, array $data): ResponseInterface
    {
        $uri = $this->baseUrl . $path;
        $body = json_encode($data);

        $request = $this->requestFactory->createRequest('POST', $uri)
            ->withHeader('Content-Type', 'application/json')
            ->withBody($this->streamFactory->createStream($body));

        $request = $this->authenticator->authenticateRequest($request);

        return $this->httpClient->sendRequest($request);
    }

    /**
     * Parse JSON response
     *
     * @param ResponseInterface $response
     * @return array
     */
    protected function parseJsonResponse(ResponseInterface $response): array
    {
        $content = $response->getBody()->getContents();
        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException(
                sprintf('Failed to parse JSON response: %s', json_last_error_msg())
            );
        }

        return $data ?? [];
    }
}
