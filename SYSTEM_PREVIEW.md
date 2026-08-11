# Dairy Farm Shop Management System — Preview

## What the system does

This is a single-admin, browser-based sales and inventory catalogue for a dairy shop. It keeps categories, suppliers/companies, products and prices; builds customer orders; generates invoices; and summarizes sales in date-based reports.

**Local URL:** <http://localhost/dfsms/>

**Demo login (from `dfsms.sql`):**

- Username: `admin`
- Password: `123456`

> The first successful login automatically upgrades the seeded legacy password hash to bcrypt.

## Main workflow

```mermaid
flowchart LR
    A[Admin login] --> B[Dashboard]
    B --> C[Create categories]
    C --> D[Create companies]
    D --> E[Add products and prices]
    E --> F[Search products]
    F --> G[Add quantities to cart]
    G --> H[Enter customer and payment details]
    H --> I[Checkout and generate invoice]
    I --> J[Invoice history]
    I --> K[Sales reports]
```

## Screen-by-screen preview

### 1. Login

The opening page uses a split layout: rotating dairy imagery on the left and an admin login form on the right. The form has username and password fields, a password visibility toggle, and a yellow **Login** button.

### 2. Dashboard

After authentication, the dashboard presents summary cards for:

- Categories
- Companies
- Products
- Total sales to date
- Sales during the last seven days
- Yesterday's sales
- Today's sales

With the currently loaded database, the catalogue contains **7 categories**, **6 companies**, and **8 products**. No invoices have been generated yet, so the sales cards begin at zero.

### 3. Catalogue setup

The left navigation groups the setup screens into:

- **Category:** add a category name and code; view, edit, or delete existing categories.
- **Company:** add a supplier/company name; view, edit, or delete companies.
- **Product:** select a category and company, enter a product name and price, then manage the resulting catalogue.

Current sample products include Amul toned milk, Mother Dairy full-cream milk, Amul butter, Patanjali sandwich bread, Paras ghee, and whipped cream.

### 4. Point-of-sale flow

The **Search Product** screen acts as the checkout workspace:

1. Search for a product by name.
2. Choose a quantity and add the product to the shopping cart.
3. Repeat the search to build a multi-item order.
4. Enter the customer's name and mobile number.
5. Select **Cash** or **Card**.
6. Select **Checkout** to save the order under one invoice number.
7. Open the generated receipt to review line items, quantities, prices, and totals.

### 5. Invoices and reports

**Invoices** lists each invoice once with its customer, contact number, payment mode, and creation date. Opening an invoice shows the full printable receipt.

The reporting menu offers two date-range views:

- **B/w Dates:** invoice-level activity between selected dates.
- **Sales:** sales totals between selected dates.

### 6. Account controls

The admin menu supports profile updates, password changes, and logout. Direct access to internal pages is protected by the session check in `includes/auth.php`.

## Technical shape

```text
Browser
  └─ PHP pages (forms + server-rendered HTML)
       ├─ Shared navbar/sidebar/footer
       ├─ Session authentication
       └─ mysqli queries
            └─ MySQL database: dfsms
                 ├─ tbladmin
                 ├─ tblcategory
                 ├─ tblcompany
                 ├─ tblproducts
                 └─ tblorders
```

The interface is built with Bootstrap-based assets, jQuery, Feather/Ion icons, DataTables, and supporting dashboard plugins bundled in `vendors/` and `dist/`.

## Quick demonstration script

For a concise demo, log in and follow this sequence:

1. Show the dashboard counts.
2. Open **Product → Manage** to show the sample catalogue.
3. Open **Search Product**, search for `milk`, and add one product.
4. Search for `Butter`, add it, and show the combined cart.
5. Enter a test customer, choose Cash, and check out.
6. Show the resulting receipt and then find it under **Invoices**.
7. Return to the dashboard to show the updated sales total.

> Checkout writes real rows to the local `tblorders` table. Use test customer details when demonstrating it.
