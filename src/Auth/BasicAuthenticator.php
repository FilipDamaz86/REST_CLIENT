<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Auth;

use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Rekrutacja\RestClient\Http\HttpClientInterface;

/**
 * Basic HTTP authentication implementation
 * Uses HTTP Basic Authentication directly (no login endpoint required)
 */
class BasicAuthenticator implements AuthenticatorInterface
{
    private string $authHeader;

    /**
     * @param HttpClientInterface $httpClient Unused, kept for interface compatibility
     * @param RequestFactoryInterface $requestFactory Unused, kept for interface compatibility
     * @param StreamFactoryInterface $streamFactory Unused, kept for interface compatibility
     * @param string $baseUrl Unused, kept for interface compatibility
     * @param string $username Username for Basic Auth
     * @param string $password Password for Basic Auth
     */
    public function __construct(
        HttpClientInterface $httpClient,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        string $baseUrl,
        string $username,
        string $password
    ) {
        $this->authHeader = 'Basic ' . base64_encode($username . ':' . $password);
    }

    /**
     * Authenticate and return access token
     * For Basic Auth, this returns the credentials (for interface compatibility)
     *
     * @return string Access token (credentials for Basic Auth)
     * @throws \Rekrutacja\RestClient\Exception\AuthenticationException
     */
    public function authenticate(): string
    {
        return $this->authHeader;
    }

    /**
     * Add Basic Authentication header to request
     *
     * @param RequestInterface $request
     * @return RequestInterface
     */
    public function authenticateRequest(RequestInterface $request): RequestInterface
    {
        return $request->withHeader('Authorization', $this->authHeader);
    }
}
