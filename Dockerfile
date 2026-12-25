FROM php:8.3-cli-alpine
WORKDIR /app
COPY index.php .
ARG APP_VERSION=dev
ENV APP_VERSION=$APP_VERSION
EXPOSE 8000
CMD ["php", "-S", "0.0.0.0:8000", "index.php"]
