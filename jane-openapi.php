<?php

return [
    'openapi-file'       => __DIR__ . '/swagger.json',
    'namespace'          => 'ScoreWiz\FootballDataSdk',
    'directory'          => __DIR__ . '/src',
    'default-fetch-mode' => 'eager',

    // The API sends UTC times like 2026-12-11T19:30:00Z
    'date-input-format' => 'Y-m-d\TH:i:sp',
    'date-format'       => 'Y-m-d\TH:i:sP',

    // Generate PHP backed enums (e.g. Model\CompetitionType) for "enum" schemas
    'enums-as-objects' => true,
];
