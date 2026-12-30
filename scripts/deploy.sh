#!/bin/bash

# Deploy gfdmusic.com on infrared-ben: pull the latest code and apply it.
#
# Usage (as benbarden, from anywhere):
#   sudo /var/www/gfdmusic/scripts/deploy.sh
#
# Runs as root for git and the ownership reset; Composer and artisan run as www-data, the
# owner of the tree, so they never leave files the site can't write to.
#
# The body is one function called on the last line: bash reads the whole function before
# running it, so a `git pull` that changes this file can't affect the run in progress.

set -e

SITE_DIR="/var/www/gfdmusic"

as_www() {
  sudo -u www-data "$@"
}

main() {
  if [ "$(id -u)" -ne 0 ]; then
    echo "Run with sudo: sudo ${SITE_DIR}/scripts/deploy.sh"
    exit 1
  fi

  cd "$SITE_DIR"

  echo "=== Pulling latest code ==="
  git pull --ff-only
  git log -1 --format='    now at %h %s'

  echo "=== Resetting ownership ==="
  chown -R www-data:www-data .
  chmod -R g+rw .

  echo "=== Installing Composer dependencies ==="
  as_www composer install --no-dev --optimize-autoloader --no-interaction

  echo "=== Running migrations ==="
  as_www php artisan migrate --force

  echo "=== Clearing caches ==="
  as_www php artisan optimize:clear
  rm -rf storage/framework/views/twig/*

  echo "=== Deploy complete ==="
}

main "$@"; exit
