<?php

namespace App\Core\Abstracts;

/**
 * Base Data Transfer Object
 */
abstract class BaseDTO
{
    /**
     * Convert the DTO to an array.
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }

    /**
     * Convert the DTO to JSON.
     */
    public function toJson(int $options = 0): string
    {
        return json_encode($this->toArray(), $options);
    }

    /**
     * Validate the DTO data.
     */
    public function validate(): bool
    {
        return true;
    }

    /**
     * Get validation errors.
     */
    public function getValidationErrors(): array
    {
        return [];
    }

    /**
     * Check if the DTO is valid.
     */
    public function isValid(): bool
    {
        return $this->validate();
    }
}
