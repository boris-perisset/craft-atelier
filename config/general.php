<?php
/**
 * General Configuration
 *
 * All of your system's general configuration settings go in here.
 * You can see a list of the default settings in `vendor/craftcms/cms/src/config/defaults/general.php`.
 */

return [
    // Global settings
    '*' => [
        'defaultWeekStartDay' => 1,
        'enableCsrfProtection' => true,
        'omitScriptNameInUrls' => true,
        'cpTrigger' => 'admin',
        'securityKey' => getenv('SECURITY_KEY'),
        'devMode' => getenv('ENVIRONMENT') === 'dev',
    ],

    // Dev environment settings
    'dev' => [
        'devMode' => true,
        'testToEmailAddress' => 'hallo@atelier-perisset.ch',
    ],

    // Production environment settings
    'production' => [
        'devMode' => false,
    ],
];

