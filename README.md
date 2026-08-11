# Dairy Farm Shop Management System

A PHP and MySQL administration system for maintaining dairy product categories, companies, products, customer sales, invoices, and sales reports.

## Local setup

1. Start Apache and MySQL in XAMPP.
2. Import `database/dfsms.sql` into a database named `dfsms`.
3. Open <http://localhost/dfsms/>.

The development database included with the project contains a legacy demonstration administrator account. Change its password before using the system with real data.

## Project layout

```text
dfsms/
├── database/          Database schema and development seed data
├── docs/              System and change documentation
├── includes/          Shared PHP configuration, security, and layout files
├── storage/logs/      Runtime PHP logs (ignored by Git)
├── src/scss/          Source stylesheets
├── dist/              Compiled frontend assets
├── vendors/           Bundled frontend dependencies
├── *.php              Web entry pages and business workflows
├── .env.example       Production database variable example
└── Gruntfile.js       Frontend asset build configuration
```

The PHP entry pages remain in the project root to preserve the application's existing URLs and relative includes.

## Documentation

- [System preview](docs/SYSTEM_PREVIEW.md)
- [Phase One changes](docs/PHASE_ONE_CHANGES.md)

## Production configuration

Configure these environment variables in Apache or the hosting environment:

```text
DFSMS_DB_HOST
DFSMS_DB_NAME
DFSMS_DB_USER
DFSMS_DB_PASSWORD
```

Do not deploy using the MySQL `root` account or an empty password.

## Backups

Local safety backups are stored under `.safety-backups/` and excluded from Git. Keep a separate, access-controlled backup outside the public web directory before production deployment.
