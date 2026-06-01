FROM php:8.2-apache

# ติดตั้ง mysqli
RUN docker-php-ext-install mysqli

# copy ไฟล์เข้า container
COPY . /var/www/html/

# เปิด port
EXPOSE 80