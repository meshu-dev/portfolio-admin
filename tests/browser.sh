#!/bin/sh
# Runs the browser tests locally: ./tests/browser.sh [pest options], e.g. ./tests/browser.sh --filter=demo
#
# lerd's PHP image is Alpine, which cannot run Playwright's Chromium, so the tests run in a Debian container that is
# removed afterwards. It joins lerd's network to reach MySQL, so lerd has to be running. The image is built the first
# time and again when the installed Playwright version changes.
set -e
cd "$(dirname "$0")/.."

version=$(node -p "require('./node_modules/playwright/package.json').version")
image="portfolio-admin-browser-tests:$version"

if ! podman image exists "$image"; then
    context=$(mktemp -d)
    podman build -t "$image" -f - "$context" <<DOCKERFILE
FROM docker.io/library/php:8.5-cli
RUN apt-get update && apt-get install -y nodejs npm libzip-dev
RUN docker-php-ext-install pdo_mysql sockets pcntl zip
RUN npx -y playwright@$version install --with-deps chromium
DOCKERFILE
    rmdir "$context"
fi

# The tests load the built assets
npm run build

exec podman run --rm --network lerd --ipc=host -v "$PWD":/app -w /app "$image" php vendor/bin/pest --testsuite=Browser "$@"
