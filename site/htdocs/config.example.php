<?php
/**
 * Copy this file to config.php and fill in your own values.
 * config.php is excluded from Git (.gitignore) and blocked from the web (.htaccess).
 */
return [
    // 'production' hides error details; use 'development' only on your own computer.
    'env' => 'production',

    // Redirect every HTTP request to HTTPS and send HSTS.
    // Turn on SSL for your domain in the InfinityFree control panel FIRST, then keep this true.
    'force_https' => true,

    // Database (InfinityFree → MySQL Databases shows these values).
    'db' => [
        'dsn'  => 'mysql:host=sqlXXX.infinityfree.com;dbname=if0_XXXXXXXX_site;charset=utf8mb4',
        'user' => 'if0_XXXXXXXX',
        'pass' => 'your-database-password',
    ],

    // Your first name as shown on the site, per language.
    'owner_name' => [
        'kk' => 'Айзере',
        'ru' => 'Айзере',
        'en' => 'Aizere',
    ],

    // Graduation countdown (DD-25). Replace with the real date when KBTU announces it.
    'studies_start'   => '2024-09-01',
    'graduation_date' => '2028-06-30',

    // Private photos folder. If your host allows it, move this OUTSIDE htdocs, e.g. dirname(__DIR__) . '/private_storage'
    'private_storage' => __DIR__ . '/private_storage',

    // Long random string used to hash IP addresses (privacy). Change it once, never share it.
    'ip_salt' => 'CHANGE-ME-to-a-long-random-string',

    // One-time token for setup.php (creates tables + your owner account). Change before uploading.
    'setup_token' => 'CHANGE-ME',

    // Show the "fun facts" in the printed CV (DD-26).
    'print_fun_facts' => false,
];
