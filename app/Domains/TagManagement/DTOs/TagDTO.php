<?php

namespace App\Domains\TagManagement\DTOs;

use App\Core\Abstracts\BaseDTO;
use Carbon\Carbon;

/**
 * Tag DTO
 *
 * Data Transfer Object for Tag data with validation and type safety.
 */
class TagDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $color = null,
        public ?Carbon $created_at = null,
        public ?Carbon $updated_at = null,
    ) {}

    /**
     * Create a TagDTO from a Tag model.
     */
    public static function fromModel($tag): static
    {
        return new static(
            id: $tag->id,
            name: $tag->name,
            color: $tag->color,
            created_at: $tag->created_at,
            updated_at: $tag->updated_at,
        );
    }

    /**
     * Create a TagDTO for creating a new tag.
     */
    public static function forCreate(array $data): static
    {
        return new static(
            name: $data['name'] ?? null,
            color: $data['color'] ?? null,
        );
    }

    /**
     * Create a TagDTO for updating a tag.
     */
    public static function forUpdate(array $data): static
    {
        return new static(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            color: $data['color'] ?? null,
        );
    }

    /**
     * Validate the DTO data.
     */
    public function validate(): bool
    {
        $errors = $this->getValidationErrors();

        return empty($errors);
    }

    /**
     * Get validation errors.
     */
    public function getValidationErrors(): array
    {
        $errors = [];

        if (empty($this->name)) {
            $errors['name'] = 'Name is required.';
        } elseif (strlen($this->name) > 50) {
            $errors['name'] = 'Name must not exceed 50 characters.';
        }

        if ($this->color && ! $this->isValidColor($this->color)) {
            $errors['color'] = 'Invalid color format. Use hex color (e.g., #FF0000).';
        }

        return $errors;
    }

    /**
     * Check if the color is a valid hex color.
     */
    private function isValidColor(string $color): bool
    {
        return preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color) === 1;
    }

    /**
     * Get only the data needed for creating a tag.
     */
    public function getCreateData(): array
    {
        return array_filter([
            'name' => $this->name,
            'color' => $this->color,
        ], function ($value) {
            return $value !== null;
        });
    }

    /**
     * Get only the data needed for updating a tag.
     */
    public function getUpdateData(): array
    {
        return array_filter([
            'name' => $this->name,
            'color' => $this->color,
        ], function ($value) {
            return $value !== null;
        });
    }

    /**
     * Get the tag name.
     */
    public function getName(): string
    {
        return $this->name ?? '';
    }

    /**
     * Get the tag color.
     */
    public function getColor(): string
    {
        return $this->color ?? '#000000';
    }

    /**
     * Check if the tag has a color.
     */
    public function hasColor(): bool
    {
        return ! empty($this->color);
    }

    /**
     * Get the display name with color.
     */
    public function getDisplayName(): string
    {
        return $this->name ?? 'Unnamed Tag';
    }
}
