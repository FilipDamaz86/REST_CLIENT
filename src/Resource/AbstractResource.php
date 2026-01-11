<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Resource;

use Rekrutacja\RestClient\Client\BaseClient;

/**
 * Abstract base class for API resources
 * Provides common functionality for resource operations
 */
abstract class AbstractResource extends BaseClient implements ResourceInterface
{
    /**
     * Get the API endpoint path for this resource
     *
     * @return string
     */
    abstract protected function getResourcePath(): string;
}
