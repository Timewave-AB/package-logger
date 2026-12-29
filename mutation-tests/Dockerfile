FROM composer:2.11.4 AS composer

# PHP 8.4, not 7.4: tests marked for PHP 8.1 and 8.4 are skipped on older versions, and their mutants would survive there.
FROM php:8.4.29-cli

# pcov is Infection's coverage driver, and git tells it which lines a branch changes.
RUN apt-get update \
	&& apt-get install --no-install-recommends --yes git unzip \
	&& rm -rf /var/lib/apt/lists/* \
	&& pecl install pcov-1.0.12 \
	&& docker-php-ext-enable pcov \
	&& git config --system --add safe.directory /app

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json /opt/infection/
RUN composer install --working-dir=/opt/infection --no-interaction --no-progress

COPY --chmod=755 run-infection.sh /usr/local/bin/

ENTRYPOINT ["run-infection.sh"]
