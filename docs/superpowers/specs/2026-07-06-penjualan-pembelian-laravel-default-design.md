# Penjualan dan Pembelian Laravel Default Design Spec

> Target stack: Laravel default with Breeze + Blade, MySQL, Laravel Storage, and a PDF package for printable reports.

**Goal:** Build a monolithic Laravel web app for sales, purchasing, customer ordering, and printable sales reports, with role-based access for `administrator`, `pegawai`, and `customer`, while following OWASP Top 10 security guidance.

**Architecture:** The app uses Laravel's default server-rendered Blade stack, with authentication from Breeze, authorization from middleware and policies, validation from Form Request classes, and business logic isolated in service classes. Inventory-changing actions run inside database transactions so stock, line items, and audit records stay consistent.

**Tech Stack:** Laravel, Breeze, Blade, MySQL, Eloquent ORM, Laravel Storage, Form Requests, Policies, Middleware, database transactions, and `barryvdh/laravel-dompdf` or an equivalent Laravel PDF package.

---

## 1. Scope

This project is a single Laravel application for a small sales-and-purchasing workflow.

Included:
- Register, login, logout, and password reset
- Role-based access control
- Master data management for users, categories, and items
- Image upload for product photos and profile photos
- Sales transactions
- Purchase transactions
- Customer purchase order flow
- Printable sales reports in PDF format

Not included:
- Payment gateway integration
- REST API or mobile app
- Multi-warehouse inventory
- Shipping integration
- Refunds, returns, or credit notes
- Advanced accounting or tax automation

## 2. Selected Approach

The app will use Laravel Breeze with Blade because it is the closest fit to “Laravel Default” and keeps the stack simple. Role handling will use a `role` column on the `users` table plus custom middleware and policies, instead of introducing a separate permission package.

Why this approach:
- Minimal dependencies
- Easy to understand for a student project
- Fast to implement and test
- Keeps the codebase close to Laravel conventions

## 3. Roles and Permissions

### Administrator
- Manage all users
- Manage categories and items
- View and process sales, purchases, and customer orders
- Generate and print reports
- Change user roles

### Pegawai
- Manage categories and items
- Create and process sales
- Create and process purchases
- Review and process customer orders
- Print sales reports

### Customer
- Register and login
- Update profile and upload profile photo
- Browse products
- Create purchase orders
- View own order history and status

Access control rule:
- Administrator can access every protected area
- Pegawai can access operational screens only
- Customer can only access catalog, profile, and own order pages

## 4. Core Functional Modules

### 4.1 Authentication

Use Breeze authentication screens and Laravel session auth.

Behavior:
- Register new account
- Login and logout
- Password hashing by Laravel defaults
- Session regeneration after login
- CSRF protection on every form
- Login throttling to reduce brute-force attempts

### 4.2 Master Data

#### Users
Fields:
- Name
- Email
- Password
- Role
- Profile photo path
- Active/inactive status

Capabilities:
- Administrator can create, edit, deactivate, and change roles
- Users can update their own profile data and photo

#### Categories
Fields:
- Name
- Slug
- Description

Capabilities:
- CRUD by administrator and pegawai

#### Items / Barang
Fields:
- Category
- SKU or item code
- Name
- Description
- Sale price
- Purchase price
- Stock quantity
- Item photo path
- Active/inactive status

Capabilities:
- CRUD by administrator and pegawai
- Upload and replace item image
- Validate stock and pricing fields

### 4.3 Sales

Sales represent outgoing transactions from the store to customers or walk-in buyers.

Behavior:
- Select one or more items
- Save line items with quantity and unit price
- Use a transaction to write the header and details atomically
- Reduce stock only after the sale is confirmed
- Store sale number, date, cashier/employee, total amount, and notes

### 4.4 Purchases

Purchases represent stock-in transactions.

Behavior:
- Select items to restock
- Save purchase header and detail rows atomically
- Increase stock only after the purchase is confirmed
- Store purchase number, date, supplier name, total amount, and notes

Supplier management is intentionally not a separate master module in the first version. A free-text supplier name field is enough for the initial scope.

### 4.5 Customer Orders / PO

PO means customer purchase order.

Behavior:
- Customer chooses items from the catalog
- Customer submits an order with quantities and notes
- Order gets a status lifecycle such as `draft`, `submitted`, `approved`, `rejected`, and `fulfilled`
- Pegawai or administrator reviews the order
- Stock is reduced when the order is fulfilled, not when it is only drafted
- Customer can view only their own orders

### 4.6 Sales Report PDF

Reports must be printable to PDF.

Behavior:
- Filter by date range
- Show summary total and line-item detail
- Generate PDF from a Blade view
- Restrict report access to administrator and pegawai
- Use server-side rendering so report output is deterministic

## 5. Data Model

The first version should be centered on these tables:

- `users`
- `categories`
- `items`
- `sales`
- `sale_items`
- `purchases`
- `purchase_items`
- `orders`
- `order_items`
- `stock_movements`
- `activity_logs`

Recommended relationships:
- User has many orders
- Category has many items
- Item belongs to category
- Sale has many sale items
- Purchase has many purchase items
- Order has many order items
- Item has many stock movements

Why add `stock_movements`:
- It makes stock changes auditable
- It reduces ambiguity when investigating totals
- It helps explain why stock changed

## 6. Application Structure

The Laravel app should stay conventional and easy to navigate.

Recommended boundaries:
- Controllers handle HTTP flow only
- Form Requests handle validation
- Policies and middleware handle authorization
- Service classes handle transaction logic and stock updates
- Blade views handle UI rendering only
- Eloquent models define relationships and mass-assignment rules

Suggested service responsibilities:
- `SaleService` for sale creation and confirmation
- `PurchaseService` for purchase creation and confirmation
- `OrderService` for customer order submission and fulfillment
- `InventoryService` for stock adjustment and movement logging
- `ReportService` for sales report data assembly

## 7. Security and OWASP Guidance

This project is not trying to “certify” OWASP compliance. The goal is to follow OWASP Top 10-style secure development practices throughout the app.

Controls to include:
- Strong authentication with hashed passwords
- Route-level authorization checks on every protected action
- Ownership checks for customer-owned records
- Form Request validation for all create and update actions
- Eloquent/query builder instead of raw SQL where possible
- Parameterized queries whenever raw SQL cannot be avoided
- Safe file upload validation for MIME type, extension, and size
- Randomized stored filenames for uploaded images
- Store uploads through Laravel Storage, not direct public execution paths
- Regenerate the session on login
- Invalidate the session on logout
- Keep debug mode off in production
- Show generic error pages to end users
- Log important mutations and administrative actions
- Review dependencies regularly with Composer and npm audit tools

Upload safety rules:
- Accept only image formats such as JPEG, PNG, and WebP
- Reject files that do not match the allowed MIME types
- Set a small size limit so uploads stay predictable
- Never trust the original client filename
- Never execute uploaded content

## 8. UX Pages

Public / auth:
- Landing page or login redirect
- Register
- Login
- Forgot password

Administrator / pegawai:
- Dashboard
- Users
- Categories
- Items
- Sales
- Purchases
- Orders / PO
- Reports

Customer:
- Dashboard
- Product catalog
- My profile
- My orders

## 9. Testing Strategy

The implementation should be covered by feature tests that prove the visible behavior of the app.

Minimum tests:
- Register and login work
- Role middleware blocks the wrong user from protected pages
- Administrator can create, update, and deactivate master data
- Pegawai can create sales, purchases, and process orders
- Customer can only view and edit their own profile and orders
- Invalid image uploads are rejected
- Valid image uploads are stored and linked correctly
- Sale creation updates stock correctly
- Purchase creation updates stock correctly
- PO status transitions are authorized and tracked
- PDF report downloads successfully for an allowed user
- Unauthorized report access is denied

## 10. Acceptance Criteria

The project is ready when all of the following are true:

- A new user can register and log in successfully
- Roles `administrator`, `pegawai`, and `customer` exist and control access correctly
- Administrator can manage users, categories, and items
- Pegawai can manage operational master data and transactions
- Customer can upload a profile photo
- Item photos can be uploaded and displayed safely
- Sales can be created and stored with details
- Purchases can be created and stored with details
- Customer can create a PO and see its status
- Sales report can be filtered and exported as PDF
- Unauthorized access is blocked by middleware or policies
- Invalid uploads are rejected
- Stock changes stay consistent with transactions

## 11. Implementation Notes

- Use database transactions for every action that changes stock
- Use soft deletes only if needed for the UI; otherwise prefer active/inactive status for simpler reporting
- Seed at least one administrator account and sample categories/items
- Keep table names and model names conventional so the app is easy to understand
- Prefer server-rendered forms and tables instead of a frontend framework
