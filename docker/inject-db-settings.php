<?php

declare(strict_types=1);

$settingsFile = $argv[1] ?? '';
$defaultFile = $argv[2] ?? '';

if ($settingsFile === '' || $defaultFile === '') {
  fwrite(STDERR, "usage: inject-db-settings.php <settings.php> <default.settings.php>\n");
  exit(1);
}

if (!is_readable($defaultFile)) {
  fwrite(STDERR, "default.settings.php not readable: {$defaultFile}\n");
  exit(1);
}

if (!file_exists($settingsFile)) {
  copy($defaultFile, $settingsFile);
}

$content = file_get_contents($settingsFile);
if ($content === false) {
  fwrite(STDERR, "cannot read settings.php\n");
  exit(1);
}

if (str_contains($content, 'DOCKER_DB_SETTINGS')) {
  exit(0);
}

$append = <<<'PHP'

// DOCKER_DB_SETTINGS
if (!isset($databases['default']['default']['database']) || $databases['default']['default']['database'] === '') {
  $databases['default']['default'] = [
    'database' => getenv('DRUPAL_DB_NAME') ?: 'drupal',
    'username' => getenv('DRUPAL_DB_USER') ?: 'drupal',
    'password' => getenv('DRUPAL_DB_PASSWORD') ?: 'drupal',
    'host' => getenv('DRUPAL_DB_HOST') ?: 'db',
    'port' => getenv('DRUPAL_DB_PORT') ?: '3306',
    'driver' => 'mysql',
    'prefix' => '',
    'collation' => 'utf8mb4_general_ci',
  ];
}
if (empty($settings['hash_salt'])) {
  $settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: 'local-dev-only-set-drupal-hash-salt-in-env';
}
PHP;

if (file_put_contents($settingsFile, $content . $append) === false) {
  exit(0);
}
