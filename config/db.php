<?php
/**
 * Database Configuration
 *
 * All of your system's database configuration settings go in here.
 */

return [
    'driver' => getenv('DB_DRIVER') ?: 'mysql',
    'server' => getenv('DB_SERVER') ?: 'localhost',
    'user' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'database' => getenv('DB_DATABASE') ?: 'craft_atelier',
    'schema' => getenv('DB_SCHEMA'),
    'tablePrefix' => getenv('DB_TABLE_PREFIX') ?: '',
    'port' => getenv('DB_PORT') ?: 3306,
];

