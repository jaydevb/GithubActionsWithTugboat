<?php

/**
 * @file
 * Tugboat-specific settings for Drupal 11.
 */

// Database configuration for Tugboat.
$databases['default']['default'] = [
  'database' => 'tugboat',
  'username' => 'tugboat',
  'password' => 'tugboat',
  'host' => 'mysql',
  'port' => '3306',
  'driver' => 'mysql',
  'prefix' => '',
  'collation' => 'utf8mb4_general_ci',
  'pdo' => [
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => FALSE,
  ],
];

// Tugboat service URL (automatically set by Tugboat).
if (!empty($_ENV['TUGBOAT_SERVICE_URL'])) {
  $base_url = $_ENV['TUGBOAT_SERVICE_URL'];
}

// Trusted host patterns for Tugboat.
if (!empty($_ENV['TUGBOAT_SERVICE_URL_HOST'])) {
  $settings['trusted_host_patterns'][] = '^' . preg_quote($_ENV['TUGBOAT_SERVICE_URL_HOST']) . '$';
}

// File system paths.
$settings['file_public_path'] = 'sites/default/files';
$settings['file_private_path'] = 'sites/default/files/private';
$settings['file_temp_path'] = '/tmp';

// Hash salt (use Tugboat's preview ID for uniqueness).
if (!empty($_ENV['TUGBOAT_PREVIEW_ID'])) {
  $settings['hash_salt'] = hash('sha256', $_ENV['TUGBOAT_PREVIEW_ID']);
} else {
  $settings['hash_salt'] = 'temporary-hash-salt-change-in-production';
}

// Disable CSS and JS aggregation for easier debugging in previews.
$config['system.performance']['css']['preprocess'] = FALSE;
$config['system.performance']['js']['preprocess'] = FALSE;

// Enable verbose error reporting for debugging.
$config['system.logging']['error_level'] = 'verbose';

// Skip file system permissions hardening.
$settings['skip_permissions_hardening'] = TRUE;

// Configure file sync directory for configuration management.
// Use absolute path for Tugboat environment
$settings['config_sync_directory'] = $app_root . '/../config';

// Enable local development services.
// Note: Uncomment if you have a development.services.yml file
// $settings['container_yamls'][] = DRUPAL_ROOT . '/sites/development.services.yml';

// Allow test modules and themes to be installed.
$settings['extension_discovery_scan_tests'] = FALSE;

// Enable access to rebuild.php.
$settings['rebuild_access'] = FALSE;

// Include Tugboat's default settings if they exist.
if (file_exists($app_root . '/' . $site_path . '/settings.ddev.php')) {
  // Include DDEV settings if using both environments
  // include $app_root . '/' . $site_path . '/settings.ddev.php';
}
