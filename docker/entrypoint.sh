#!/usr/bin/env bash
set -euo pipefail

PROJECT_ROOT="/var/www/html"
APP_ROOT="${PROJECT_ROOT}/web"
APP_ENV="${APP_ENV:-local}"

if [ ! -f "${APP_ROOT}/index.php" ]; then
  rm -rf /tmp/drupal-bootstrap
  composer create-project --no-interaction "drupal/recommended-project:${DRUPAL_VERSION}" /tmp/drupal-bootstrap
  cp -a /tmp/drupal-bootstrap/. "${PROJECT_ROOT}/"
  rm -rf /tmp/drupal-bootstrap
fi

if [ -f "${PROJECT_ROOT}/composer.json" ] && [ ! -x "${PROJECT_ROOT}/vendor/bin/drush" ]; then
  composer --working-dir="${PROJECT_ROOT}" require --no-interaction drush/drush
fi

if [ "${APP_ENV}" = "local" ] && [ -f "${PROJECT_ROOT}/composer.json" ]; then
  if ! composer --working-dir="${PROJECT_ROOT}" show drupal/devel >/dev/null 2>&1; then
    composer --working-dir="${PROJECT_ROOT}" require --no-interaction drupal/devel
  fi
  if [ -f "${APP_ROOT}/sites/default/settings.php" ] && [ -x "${PROJECT_ROOT}/vendor/bin/drush" ]; then
    "${PROJECT_ROOT}/vendor/bin/drush" --root="${APP_ROOT}" en devel -y || true
  fi
fi

if [ -f "${APP_ROOT}/sites/default/default.settings.php" ]; then
  php /usr/local/share/docker/inject-db-settings.php "${APP_ROOT}/sites/default/settings.php" "${APP_ROOT}/sites/default/default.settings.php" || true
  chmod 644 "${APP_ROOT}/sites/default/settings.php" 2>/dev/null || true
fi

mkdir -p "${PROJECT_ROOT}/web/sites/default/files"
chown -R www-data:www-data "${PROJECT_ROOT}/web/sites/default/files" 2>/dev/null || true
chmod -R 775 "${PROJECT_ROOT}/web/sites/default/files" 2>/dev/null || true

exec "$@"
