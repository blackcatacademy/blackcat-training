<?php

declare(strict_types=1);

namespace BlackCat\Training\Config;

use BlackCat\Training\Course\CourseCatalog;
use BlackCat\Training\Course\CourseDefinition;
use InvalidArgumentException;

final class TrainingConfig
{
    public function __construct(private readonly CourseCatalog $catalog)
    {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Training config not found: {$path}");
        }

        $payload = require $path;
        if (!is_array($payload)) {
            throw new InvalidArgumentException('Training config must return array');
        }

        $courses = [];
        foreach ($payload as $course) {
            $courses[] = CourseDefinition::fromArray($course);
        }

        return new self(new CourseCatalog($courses));
    }

    public function catalog(): CourseCatalog
    {
        return $this->catalog;
    }
}
