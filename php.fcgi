#!/bin/bash

PHP_INI_SCAN_DIR=/home/qyn828xa/.sh.phpmanager/php74.d
export PHP_INI_SCAN_DIR

DEFAULTPHPINI=/home/qyn828xa/dev.maxauto24.com/max0184/php-fcgi.ini
exec /opt/cpanel/ea-php74/root/usr/bin/php-cgi -c ${DEFAULTPHPINI}
