<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Http;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * HTTP client interface for making requests
 */
interface HttpClientInterface
{
    /**
     * Send HTTP request and return response
     *
     * @param RequestInterface $request
     * @return ResponseInterface
     * @throws \Rekrutacja\RestClient\Exception\RequestException
     */
    public function sendRequest(RequestInterface $request): ResponseInterface;
}
