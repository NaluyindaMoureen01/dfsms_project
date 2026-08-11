# Phase One Changes

## Overview

Phase One focused on stabilizing the existing Dairy Farm Shop Management System and protecting its current data and workflows. The user interface and database structure were intentionally preserved while the most immediate security and reliability problems were corrected.

## Objectives completed

- Created recoverable backups before modifying the project.
- Initialized local Git version control.
- Removed dangerous copied code from unrelated pages.
- Protected state-changing requests against cross-site request forgery (CSRF).
- Replaced unsafe database queries with prepared statements.
- Strengthened authentication and session handling.
- Added server-side validation and safer output rendering.
- Improved checkout failure handling without redesigning the database.
- Verified the application through syntax, HTTP, authentication, and database checks.

## 1. Recovery and version control

Before making the Phase One changes, timestamped backups were created in:

```text
.safety-backups/phase1-20260811-150004/
```

The backup contains:

- `dfsms-before-phase1.sql` — database dump taken before Phase One.
- `dfsms-code-before-phase1.zip` — archive of the project source before Phase One.

A Git repository was initialized in the project. The `.gitignore` file excludes:

- Safety backups
- Virtual environments
- Environment files containing secrets
- Runtime files under `storage/logs`

The backup directory must not be deleted until the Phase One version has been tested and accepted.

## 2. Shared security foundation

The new `includes/security.php` file provides reusable security functions:

- Secure session initialization
- CSRF token creation
- CSRF token fields for HTML forms
- CSRF request verification
- Strict decoding and validation of encoded record IDs
- `YYYY-MM-DD` date validation
- HTML escaping through the `h()` helper

The session configuration now uses:

- Cookie-only sessions
- Strict session mode
- `HttpOnly` cookies
- `SameSite=Lax`
- Secure cookies when the application is served through HTTPS

The following response headers are also applied:

```text
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=()
```

## 3. CSRF protection

CSRF protection was added to authenticated POST requests and the login form.

Protected actions include:

- Login
- Category creation, editing, and deletion
- Company creation, editing, and deletion
- Product creation and editing
- Product search and cart operations
- Checkout
- Profile updates
- Password changes
- Report date submissions
- Logout

A request with a missing or invalid token is rejected with HTTP status `403` and no data is changed.

## 4. Authentication and session improvements

The login and account workflows were strengthened as follows:

- The session ID is regenerated after a successful login.
- The session ID is regenerated after a password change.
- Login failures use a generic error message.
- A session-based limit of five failed login attempts within five minutes was added.
- The existing legacy MD5 password migration remains available for old accounts.
- Successful legacy authentication automatically replaces the MD5 hash with bcrypt.
- New passwords must contain at least eight characters.
- Password confirmation is checked on the server, not only in JavaScript.
- Logout clears the session and expires the session cookie.
- Logout now requires a CSRF-protected POST request.
- Unauthenticated access redirects directly to the login page.

The login page also received these usability fixes:

- The password visibility icon is a separate interactive button beside the field.
- The control updates its accessible label, pressed state, tooltip, and icon.
- “Having trouble logging in?” was changed to “Forgot password?”
- The recovery panel explains that the administrator must be contacted.

The current forgot-password feature is guidance only. Automated reset tokens and email delivery are deferred to a later phase.

## 5. Dangerous copied logic removed

Unrelated invoice and reporting pages contained copied deletion code that could delete category records. That code was removed from:

- `invoice.php`
- `invoices.php`
- `view-invoice.php`
- `bwdate-report-details.php`
- `sales-report-details.php`

Unrelated company-insertion code was removed from:

- `bwdate-report-ds.php`
- `sales-report-ds.php`

These pages can no longer perform those unintended mutations.

## 6. Safe deletion behavior

Category and company deletion previously used `GET` query parameters. This meant that following a link could delete data.

Deletion now uses:

- A `POST` form
- A CSRF token
- An integer record ID
- A prepared `DELETE` statement
- A browser confirmation prompt

Affected files:

- `manage-categories.php`
- `manage-companies.php`

## 7. Database query hardening

User-controlled values were removed from interpolated SQL strings and passed through prepared statements in the affected workflows.

Hardened areas include:

- Login
- Profile lookup and update
- Category, company, and product creation and editing
- Category and company deletion
- Product search and cart lookup
- Invoice lookup
- Invoice item lookup
- Between-date reports
- Sales reports
- Password changes

Queries that contain no user-controlled values, such as dashboard totals and complete catalogue listings, remain direct static queries.

## 8. Input validation

Additional server-side validation was introduced for:

- Category names and codes
- Company names
- Product names and prices
- Category and company selection when adding products
- Encoded record IDs
- Profile name, email address, and mobile number
- Customer name and contact number
- Accepted payment modes
- Cart product IDs and quantities
- Report date format and date order
- Current, new, and confirmation passwords

Client-side validation is still used for convenience, but server-side validation is now authoritative.

## 9. Output escaping

Previously unsafe values are now HTML-escaped before being placed into forms, tables, invoices, and profile screens. This reduces the risk of stored cross-site scripting through fields such as:

- Customer name
- Contact number
- Product name
- Category and company names
- Administrator profile details
- Payment mode
- Invoice metadata

## 10. Cart and checkout stabilization

Cart mutation through `GET` links was removed:

- Removing an item now uses POST.
- Emptying the cart now uses POST.
- Both actions require a CSRF token.

Checkout now:

1. Requires a non-empty server-side cart.
2. Uses the server-side cart as the source of product IDs and quantities.
3. Validates customer and payment details.
4. Validates product IDs and quantity ranges.
5. Begins a MySQL transaction.
6. Inserts every invoice line.
7. Commits only when all line insertions succeed.
8. Rolls back the complete checkout if an insertion fails.
9. Clears the cart only after a successful commit.
10. Records unexpected checkout failures in the PHP error log.

This protects against partially saved invoices. A complete invoice-header and invoice-item redesign remains part of a later phase.

## 11. Configuration improvements

Database settings in `includes/config.php` can now be supplied through environment variables:

```text
DFSMS_DB_HOST
DFSMS_DB_NAME
DFSMS_DB_USER
DFSMS_DB_PASSWORD
```

The root `.env.example` file documents the required values. Local XAMPP defaults remain available as a development fallback so the current installation continues to work.

For production, create a dedicated MySQL user with access only to the DFSMS database. Do not deploy using the `root` database account or an empty password.

## 12. Verification performed

The following checks passed after implementation:

| Check | Result |
|---|---|
| PHP syntax validation across project PHP files | PASS |
| Login page request | HTTP 200 |
| Valid administrator login | PASS |
| Authenticated dashboard request | HTTP 200 |
| Dashboard content detected | PASS |
| POST without CSRF token | Rejected with HTTP 403 |
| GET request to logout | Rejected with HTTP 405 |
| CSRF-protected POST logout | PASS |
| Protected page after logout | Redirected to login |
| Dangerous copied deletion blocks remaining | 0 |

Database row counts after testing remained:

| Table | Rows |
|---|---:|
| Categories | 7 |
| Companies | 6 |
| Products | 8 |
| Orders | 0 |

No catalogue or sales records were added or removed during verification.

## Files added

- `.env.example`
- `.gitignore`
- `includes/security.php`
- `docs/PHASE_ONE_CHANGES.md`

## Main files updated

- `includes/auth.php`
- `includes/config.php`
- `includes/footer.php`
- `includes/navbar.php`
- `index.php`
- `logout.php`
- `add-category.php`
- `add-company.php`
- `add-product.php`
- `edit-category.php`
- `edit-company.php`
- `edit-product.php`
- `manage-categories.php`
- `manage-companies.php`
- `profile.php`
- `change-password.php`
- `search-product.php`
- `invoice.php`
- `invoices.php`
- `view-invoice.php`
- `bwdate-report-ds.php`
- `bwdate-report-details.php`
- `sales-report-ds.php`
- `sales-report-details.php`

## Deferred work

Phase One does not make the complete application production-ready. The following work remains intentionally deferred:

- Normalized database relationships and foreign keys
- Separate invoice and invoice-item tables
- Historical unit-price snapshots
- Unique invoice constraints at database level
- Full stock and inventory movement tracking
- Supplier purchases, returns, damages, and expiry handling
- User roles and permissions
- Persistent audit logging
- Automated forgot-password tokens and email delivery
- Deployment-specific HTTPS and server configuration
- Automated regression and security test suite
- Production monitoring and automated backup scheduling

These items should be handled in subsequent phases after the Phase One version has been reviewed and accepted.

## Rollback procedure

If Phase One must be reverted:

1. Stop Apache or place the application into maintenance mode.
2. Preserve a copy of the current project and database for investigation.
3. Restore the project from `dfsms-code-before-phase1.zip`.
4. Restore the database from `dfsms-before-phase1.sql` only if database data was affected.
5. Restart the services and verify login, catalogue counts, and reports.

Restoring the database will overwrite data created after the backup, so it should only be done after confirming that newer records are no longer required or have been exported separately.
