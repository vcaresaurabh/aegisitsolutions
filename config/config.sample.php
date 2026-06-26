<?php
/**
 * Aegis It Solutions — Config Sample
 * COPY this file to config.php and fill in real credentials.
 * config.php is gitignored — NEVER commit credentials.
 */
return [
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'aegisitsolutions_db',
        'user' => 'aegisitsolutions_user',
        'pass' => 'CHANGE_ME_strong_password',
    ],
    'smtp' => [
        'host'         => 'smtp.hostinger.com',
        'port'         => 587,
        'user'         => 'noreply@aegisitsolutions.org',
        'pass'         => 'CHANGE_ME_smtp_password',
        'from_address' => 'noreply@aegisitsolutions.org',
        'from_name'    => 'Aegis It Solutions',
        'admin_email'  => 'admin@aegisitsolutions.org',
    ],
    'app' => [
        'url'         => 'https://aegisitsolutions.org',
        'debug'       => false,
        'timezone'    => 'America/New_York',
        'admin_pass'  => '', // Use password_hash() to generate this
    ],
];
