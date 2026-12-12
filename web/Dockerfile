FROM php:8.2-apache

# PostgreSQL + image (GD) extensions, plus the qrencode CLI used to render QR codes,
# and curl for the "link preview" feature.
RUN apt-get update \
	&& apt-get install -y --no-install-recommends \
		libpq-dev libpng-dev qrencode curl ca-certificates \
	&& docker-php-ext-install pdo pdo_pgsql gd \
	&& a2enmod rewrite headers \
	&& rm -rf /var/lib/apt/lists/*

# Lab PHP settings.
COPY php.lab.ini /usr/local/etc/php/conf.d/zz-lab.ini

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
# Strip any CR added by a Windows checkout, then make it executable. Without this
# a CRLF script fails inside the container with "/bin/sh^M: bad interpreter".
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
	&& chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
