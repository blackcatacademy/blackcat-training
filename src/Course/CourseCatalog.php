<?php

declare(strict_types=1);

namespace BlackCat\Training\Course;

use InvalidArgumentException;

final class CourseCatalog
{
    /**
     * @var array<string,CourseDefinition>
     */
    private array $courses = [];

    /**
     * @param CourseDefinition[] $courses
     */
    public function __construct(array $courses)
    {
        foreach ($courses as $course) {
            $this->courses[$course->id()] = $course;
        }
    }

    /**
     * @return CourseDefinition[]
     */
    public function all(): array
    {
        return array_values($this->courses);
    }

    public function get(string $id): CourseDefinition
    {
        if (!isset($this->courses[$id])) {
            throw new InvalidArgumentException("Course {$id} not found");
        }

        return $this->courses[$id];
    }
}
