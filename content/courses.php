<?php

declare(strict_types=1);

return [
    [
        'id' => 'dev-onboarding',
        'title' => 'Developer Onboarding',
        'description' => 'Intro to BlackCat stack, repositories, CLI usage.',
        'modules' => ['core-overview', 'cli-basics', 'simulator-lab'],
        'difficulty' => 'beginner',
    ],
    [
        'id' => 'security-advanced',
        'title' => 'Advanced Security Practices',
        'description' => 'Zero trust, crypto policies, governance integration.',
        'modules' => ['threat-modeling', 'crypto', 'incident-response'],
        'difficulty' => 'advanced',
    ],
];
