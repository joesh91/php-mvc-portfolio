<?php

declare(strict_types=1);

/**
 * Application configuration.
 *
 * Reads settings from the private .env file and
 * returns them as an associative array.
 */

// Locate the private environment configuration.
$envFile = dirname(__DIR__) . '/.env';

// Stop execution if the environment file is missing.
if (!is_file($envFile) || !is_readable($envFile)) {
    throw new RuntimeException(
        'Environment configuration file is missing or unreadable.'
    );
}

// Parse environment settings without interpreting values.
$env = parse_ini_file(
    $envFile,
    false,
    INI_SCANNER_RAW
);

if ($env === false) {
    throw new RuntimeException(
        'Unable to read the environment configuration.'
    );
}

// Validate application environment.
$environment = $env['APP_ENV'] ?? 'production';

if (!in_array($environment, ['development', 'production'], true)) {
    throw new RuntimeException(
        'Invalid application environment configuration.'
    );
}

// Validate debug setting.
$debug = filter_var(
    $env['APP_DEBUG'] ?? 'false',
    FILTER_VALIDATE_BOOLEAN,
    FILTER_NULL_ON_FAILURE
);

if ($debug === null) {
    throw new RuntimeException(
        'Invalid application debug configuration.'
    );
}

// Never enable debug mode in production.
if ($environment === 'production') {
    $debug = false;
}

// Validate database port.
$databasePort = filter_var(
    $env['DB_PORT'] ?? '3306',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 65535,
        ],
    ]
);

if ($databasePort === false) {
    throw new RuntimeException(
        'Invalid database port configuration.'
    );
}

// Validate required database settings.
$requiredDatabaseSettings = [
    'DB_HOST',
    'DB_NAME',
    'DB_USERNAME',
];

foreach ($requiredDatabaseSettings as $setting) {
    if (
        !isset($env[$setting]) ||
        !is_string($env[$setting]) ||
        trim($env[$setting]) === ''
    ) {
        throw new RuntimeException(
            "Missing required database configuration: {$setting}"
        );
    }
}

// Return application and database settings.
return [

    'app' => [
        'name' => $env['APP_NAME'] ?? 'PHP Portfolio',
        'environment' => $environment,
        'debug' => $debug,
    ],

    'database' => [
        'host' => trim($env['DB_HOST']),
        'port' => $databasePort,
        'name' => trim($env['DB_NAME']),
        'username' => trim($env['DB_USERNAME']),
        'password' => $env['DB_PASSWORD'] ?? '',
        'charset' => 'utf8mb4',
    ],

    'uploads' => [
        'project_directory' => BASE_PATH . '/public/uploads/projects',
        'project_url' => '/uploads/projects',
        'max_size' => 2 * 1024 * 1024,
    ],

];
