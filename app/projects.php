<?php

declare(strict_types=1);

function projectEntries(): array
{
    $projects = [];
    foreach ([...sectionEntries('progetti'), ...sectionEntries('progetti-tecnici')] as $project) {
        $content = require $project['file'];
        if (!is_array($content)) {
            throw new RuntimeException("Invalid project: {$project['slug']}.");
        }
        $projects[] = $project + $content + ['description' => ''];
    }

    return $projects;
}
