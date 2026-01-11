<?php

declare(strict_types=1);

namespace Rekrutacja\RestClient\Model;

/**
 * Producer model representing a producer entity
 */
class Producer
{
    private $id = null;
    private $name;
    private $description = null;

    public function __construct(string $name, ?string $description = null, ?int $id = null)
    {
        $this->name = $name;
        $this->description = $description;
        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Convert to array for API requests
     *
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
        ];

        if ($this->description !== null) {
            $data['description'] = $this->description;
        }

        return $data;
    }

    /**
     * Create Producer from API response array
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'] ?? '',
            $data['description'] ?? null,
            $data['id'] ?? null
        );
    }
}
