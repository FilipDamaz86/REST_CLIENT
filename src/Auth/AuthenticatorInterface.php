<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Auth;

use Psr\Http\Message\RequestInterface;

/**
 * Interface for authentication mechanisms
 */
interface AuthenticatorInterface
{
    /**
     * Authenticate and return access token
     *
     * @return string Access token
     * @throws \Rekrutacja\RestClient\Exception\AuthenticationException
     */
    public function authenticate(): string;

    /**
     * Add authentication headers to request
     *
     * @param RequestInterface $request
     * @return RequestInterface
     */
    public function authenticateRequest(RequestInterface $request): RequestInterface;
}
