# Production-like local environment: Apache + mod_php, like the Lnu server.
# Used by docker-compose.apache.yml.
FROM php:8.5-apache

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y --no-install-recommends git zip unzip msmtp-mta \
    && curl -sSL https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions -o - | sh -s \
        curl gd intl ldap mbstring mysqli zip exif \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && curl -sLS https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs \
    && printf 'account default\nhost mailpit\nport 1025\nfrom easyappointments@localhost\n' > /etc/msmtprc \
    && echo 'sendmail_path = "/usr/bin/msmtp -t"' > /usr/local/etc/php/conf.d/mail.ini \
    && printf 'upload_max_filesize = 20M\npost_max_size = 25M\n' > /usr/local/etc/php/conf.d/uploads.ini \
    && a2enmod rewrite headers \
    && apt-get -y autoremove && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY vhost.conf /etc/apache2/sites-available/000-default.conf

CMD ["bash", "docker/apache/start-container"]
