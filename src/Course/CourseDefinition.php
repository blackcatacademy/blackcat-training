<?php

declare(strict_types=1);

namespace BlackCat\Training\Course;

use InvalidArgumentException;

final class CourseDefinition
{
    private function __construct(
        private readonly string $id,
        private readonly string $title,
        private readonly string $description,
        private readonly array $modules,
        private readonly string $difficulty
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'title'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Course missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['title'],
            (string) ($payload['description'] ?? ''),
            array_map('strval', $payload['modules'] ?? []),
            (string) ($payload['difficulty'] ?? 'beginner')
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function description(): string
    {
        return $this->description;
    }

    /**
     * @return string[]
     */
    public function modules(): array
    {
        return $this->modules;
    }

    public function difficulty(): string
    {
        return $this->difficulty;
    }
}
