B2db PHP ORM
============
B2db is a lightweight ORM and DBAL for modern PHP applications (PHP 8.5 or newer) that works with MySQL, MariaDB, Postgres
and Microsoft SQL server.

B2db uses a Data Mapper pattern implementing Active Records. Read more about the architecture in [b2db architecture](docs/architecture.md) 

# Getting started

## Install composer
B2db uses [composer](https://getcomposer.org) for dependency management, and 
should be installed and used via composer.

For more information about how to set up b2db, see [Installation and setup](docs/installation.md)

## Documentation 
Browse [the documentation](docs/README.md)

## Development

Install dependencies and run the checks:

```
composer install
composer test
composer analyse
```

Database integration tests are skipped by default. To run them, configure a test database and set the connection variables:

```
B2DB_TEST_DRIVER=pgsql B2DB_TEST_HOST=127.0.0.1 B2DB_TEST_PORT=5432 \
B2DB_TEST_USERNAME=b2db B2DB_TEST_PASSWORD=b2db B2DB_TEST_DATABASE=b2db_test \
composer test
```

Supported integration drivers are `mysql` and `pgsql`..