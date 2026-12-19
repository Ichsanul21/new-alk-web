<?php

return [
    'projects' => [
        [
            'title' => 'Operations dashboard',
            'summary' => 'Example: one screen for daily stock, production, and shipping.',
            'tags' => ['Dashboard', 'Operations'],
            'icon' => 'data',
        ],
        [
            'title' => 'Sensor monitoring',
            'summary' => 'Example: temperature, humidity, and device status on one map.',
            'tags' => ['IoT', 'Sensor'],
            'icon' => 'iot',
        ],
        [
            'title' => 'Archive search',
            'summary' => 'Example: find old documents with a normal sentence.',
            'tags' => ['AI', 'Search'],
            'icon' => 'ai',
        ],
    ],

    'articles' => [
        [
            'topic' => 'Software',
            'title' => 'The dashboard nobody opens',
            'excerpt' => 'Example: why the first dashboard stops being used after launch.',
            'icon' => 'software',
        ],
        [
            'topic' => 'Data',
            'title' => 'Messy sensor data',
            'excerpt' => 'Example: three things that usually go wrong before the dashboard is built.',
            'icon' => 'data',
        ],
        [
            'topic' => 'IoT',
            'title' => 'Sensors that survive the field',
            'excerpt' => 'Example: choosing hardware for the site, not the catalog.',
            'icon' => 'iot',
        ],
    ],

    'case_study' => [
        'stages' => [
            ['label' => 'Problem', 'body' => 'Example: production data is still moved by hand from three sources.'],
            ['label' => 'Solution', 'body' => 'Example: one data flow and a dashboard for the operations team.'],
            ['label' => 'Running system', 'body' => 'Example: the system is used daily and maintained by the internal team.'],
        ],
    ],
];
