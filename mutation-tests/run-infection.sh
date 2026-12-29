#!/bin/sh
# Infection stops its own first test run at the first output on stderr, where these tests write on purpose.
# So PHPUnit runs first, and Infection reuses its coverage.
set -eu

if ! php -d pcov.directory="$PWD/src" vendor/bin/phpunit --coverage-filter src --coverage-xml=/tmp/coverage/coverage-xml --log-junit=/tmp/coverage/junit.xml > /tmp/phpunit.log 2>&1; then
	cat /tmp/phpunit.log
	exit 1
fi

exec /opt/infection/vendor/bin/infection --coverage=/tmp/coverage --skip-initial-tests --with-uncovered --show-mutations=max "$@"
