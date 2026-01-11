<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Resource;

use Rekrutacja\RestClient\Exception\RequestException;
use Rekrutacja\RestClient\Model\Producer;

/**
 * Producer resource client for managing producers
 */
class ProducerResource extends AbstractResource
{
    private const RESOURCE_PATH = '/shop_api/v1/producers';

    protected function getResourcePath(): string
    {
        return self::RESOURCE_PATH;
    }

    /**
     * Get all producers
     *
     * @return Producer[]
     * @throws RequestException
     */
    public function getAll(): array
    {
        $response = $this->get($this->getResourcePath());
        $data = $this->parseJsonResponse($response);

        $producers = [];
        if (is_array($data)) {
            foreach ($data as $item) {
                $producers[] = Producer::fromArray($item);
            }
        }

        return $producers;
    }

    /**
     * Create a new producer
     *
     * @param Producer $producer
     * @return Producer Created producer with ID
     * @throws RequestException
     */
    public function createOne(Producer $producer): Producer
    {
        $response = $this->post($this->getResourcePath(), $producer->toArray());
        $data = $this->parseJsonResponse($response);

        return Producer::fromArray($data);
    }
}
