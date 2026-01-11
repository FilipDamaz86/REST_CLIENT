<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Exception;

/**
 * Exception thrown when HTTP request fails
 */
class RequestException extends ClientException
{
    private $statusCode;
    private $responseBody;

    public function __construct(
        string $message,
        int $statusCode,
        ?string $responseBody = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->statusCode = $statusCode;
        $this->responseBody = $responseBody;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getResponseBody(): ?string
    {
        return $this->responseBody;
    }
}
