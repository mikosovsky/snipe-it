# Running the Test Suite

This document is targeted at developers looking to make modifications to this application's code base and want to run the existing test suite.

Before starting, follow the [instructions](README.md#installation) for installing the application locally and ensure you can load it in a browser properly.

## SQL Server Test Stack

The repository ships with a dedicated Docker Compose file for testing against Microsoft SQL Server:

```shell
docker compose -f docker-compose.test.sqlsrv.yml up --build
```

The test stack reads `.env.dev.sqlsrv.docker` and starts a containerized SQL Server database.

## Unit and Feature Tests

Now you are ready to run the entire test suite from your terminal:

```shell
php artisan test
````

To run individual test files, you can pass the path to the test that you want to run:

```shell
php artisan test tests/Unit/AccessoryTest.php
```

Some tests, like ones concerning LDAP, are marked with the `@group` annotation. Those groups can be run, or excluded, using the `--group` or `--exclude-group` flags:

```shell
php artisan test --group=ldap

php artisan test --exclude-group=ldap
```
This can be helpful if a set of tests are failing because you don't have an extension, like LDAP, installed.
