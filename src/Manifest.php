<?php

declare(strict_types=1);

namespace BlackCat\Training;

/**
 * Auto-generated descriptor stub to anchor blackcat-training source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-training';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Education & certification.',
            'integrations' => 'Courses, labs, certifications for developers/customers.',
            'status' => 'bootstrap',
        ];
    }
}
