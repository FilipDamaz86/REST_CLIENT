<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Rekrutacja\RestClient\Auth\AuthenticatorInterface;
use Rekrutacja\RestClient\Auth\BasicAuthenticator;
use Rekrutacja\RestClient\Http\HttpClient;
use Rekrutacja\RestClient\Http\HttpClientInterface;
use Rekrutacja\RestClient\Resource\ProducerResource;

/**
 * Main REST API client
 */
class RestClient
{
    private ProducerResource $producers;

    public function __construct(
        HttpClientInterface $httpClient,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        AuthenticatorInterface $authenticator,
        string $baseUrl
    ) {
        $this->producers = new ProducerResource(
            $httpClient,
            $requestFactory,
            $streamFactory,
            $authenticator,
            $baseUrl
        );
    }

    /**
     * Create client with default PSR-18 implementation
     *
     * @param ClientInterface $httpClient
     * @param RequestFactoryInterface $requestFactory
     * @param StreamFactoryInterface $streamFactory
     * @param string $baseUrl
     * @param string $username
     * @param string $password
     * @return self
     */
    public static function create(
        ClientInterface $httpClient,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        string $baseUrl,
        string $username,
        string $password
    ): self {
        $client = new HttpClient($httpClient);
        $authenticator = new BasicAuthenticator(
            $client,
            $requestFactory,
            $streamFactory,
            $baseUrl,
            $username,
            $password
        );

        return new self(
            $client,
            $requestFactory,
            $streamFactory,
            $authenticator,
            $baseUrl
        );
    }

    /**
     * Get producers resource client
     *
     * @return ProducerResource
     */
    public function producers(): ProducerResource
    {
        return $this->producers;
    }
}
