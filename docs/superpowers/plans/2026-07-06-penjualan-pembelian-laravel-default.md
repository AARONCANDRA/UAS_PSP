# Penjualan dan Pembelian Laravel Default Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a Laravel Breeze + Blade web app for sales, purchasing, customer PO, master data management, image uploads, and printable PDF sales reports with role-based access.

**Architecture:** Start from a fresh Laravel app, add Breeze for auth, then layer role middleware, Form Requests, policies, and service classes on top. Keep transactional business logic in dedicated services so stock changes, line items, uploads, and logs stay consistent and easy to test.

**Tech Stack:** Laravel, Breeze, Blade, MySQL, Eloquent, Form Requests, Policies, Middleware, Laravel Storage, database transactions, and `barryvdh/laravel-dompdf` for PDF output.

---

### Task 1: Scaffold Laravel and Breeze

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/composer.json`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/package.json`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/.env.example`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/welcome.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/layouts/app.blade.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('guest can see the landing page', function () {
    $this->get('/')->assertOk();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=guest_can_see_the_landing_page`
Expected: FAIL because the Laravel app and route do not exist yet.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=guest_can_see_the_landing_page`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "chore: scaffold laravel app with breeze"
```

### Task 2: Add role column, seed users, and protect routes

**Files:**
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000001_create_users_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000002_add_role_and_status_to_users_table.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/User.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Middleware/EnsureRole.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/bootstrap/app.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/seeders/DatabaseSeeder.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/seeders/UserSeeder.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/RoleAccessTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('customer cannot access admin dashboard', function () {
    $user = \App\Models\User::factory()->create(['role' => 'customer']);

    $this->actingAs($user)
        ->get('/admin/dashboard')
        ->assertForbidden();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=customer_cannot_access_admin_dashboard`
Expected: FAIL because the route and middleware are not yet implemented.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless($request->user() && in_array($request->user()->role, $roles, true), 403);

        return $next($request);
    }
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=customer_cannot_access_admin_dashboard`
Expected: PASS after routes use the middleware.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add role-based access control"
```

### Task 3: Build auth-friendly dashboard layout and navigation

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/dashboard.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/components/nav-link.blade.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/layouts/app.blade.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/DashboardAccessTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('authenticated user can see dashboard', function () {
    $user = \App\Models\User::factory()->create(['role' => 'pegawai']);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=authenticated_user_can_see_dashboard`
Expected: FAIL because dashboard view and route are incomplete.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=authenticated_user_can_see_dashboard`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add authenticated dashboard"
```

### Task 4: Create master data schema for categories, items, and uploads

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000003_create_categories_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000004_create_items_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000005_create_activity_logs_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/Category.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/Item.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/ActivityLog.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/MasterDataSchemaTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('item belongs to a category', function () {
    $category = \App\Models\Category::factory()->create();
    $item = \App\Models\Item::factory()->create(['category_id' => $category->id]);

    expect($item->category->id)->toBe($category->id);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=item_belongs_to_a_category`
Expected: FAIL because tables and models do not exist yet.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->timestamps();
});
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=item_belongs_to_a_category`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add master data schema"
```

### Task 5: Implement Form Requests and CRUD controllers for categories and items

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/CategoryController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/ItemController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/StoreCategoryRequest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/StoreItemRequest.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/categories/index.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/items/index.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/CategoryCrudTest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/ItemCrudTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('pegawai can create category', function () {
    $user = \App\Models\User::factory()->create(['role' => 'pegawai']);

    $this->actingAs($user)
        ->post('/categories', [
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Kategori barang elektronik',
        ])
        ->assertRedirect();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=pegawai_can_create_category`
Expected: FAIL because controller, route, and validation do not exist yet.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

public function store(StoreCategoryRequest $request)
{
    Category::create($request->validated());

    return redirect()->route('categories.index');
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=pegawai_can_create_category`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add category and item crud"
```

### Task 6: Add upload handling for item photos and profile photos

**Files:**
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/User.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/Item.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/FileUploadService.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/UpdateProfileRequest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/StoreItemRequest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/ImageUploadTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('invalid image upload is rejected', function () {
    $user = \App\Models\User::factory()->create(['role' => 'pegawai']);

    $this->actingAs($user)
        ->post('/items', [
            'name' => 'Mouse',
            'category_id' => 1,
            'sale_price' => 50000,
            'purchase_price' => 40000,
            'stock_quantity' => 10,
            'photo' => \Illuminate\Http\UploadedFile::fake()->create('malware.php', 10),
        ])
        ->assertSessionHasErrors(['photo']);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=invalid_image_upload_is_rejected`
Expected: FAIL because validation and upload service are incomplete.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

$request->validate([
    'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
]);
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=invalid_image_upload_is_rejected`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add safe image uploads"
```

### Task 7: Build sales, purchase, and order tables with item detail lines

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000006_create_sales_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000007_create_sale_items_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000008_create_purchases_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000009_create_purchase_items_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000010_create_orders_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000011_create_order_items_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/migrations/2026_07_06_000012_create_stock_movements_table.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/Sale.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/SaleItem.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/Purchase.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/PurchaseItem.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/Order.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/OrderItem.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Models/StockMovement.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/TransactionSchemaTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('sale has many sale items', function () {
    $sale = \App\Models\Sale::factory()->create();

    expect($sale->items)->toBeInstanceOf(\Illuminate\Database\Eloquent\Collection::class);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=sale_has_many_sale_items`
Expected: FAIL because the schema and relations are not built yet.

- [ ] **Step 3: Write minimal implementation**

```php
public function items()
{
    return $this->hasMany(SaleItem::class);
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=sale_has_many_sale_items`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add transaction schema"
```

### Task 8: Implement inventory services and transactional stock updates

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/InventoryService.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/SaleService.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/PurchaseService.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/OrderService.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/StockUpdateTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('sale decreases stock when confirmed', function () {
    $item = \App\Models\Item::factory()->create(['stock_quantity' => 10]);

    app(\App\Services\SaleService::class)->create([
        'items' => [
            ['item_id' => $item->id, 'quantity' => 2, 'unit_price' => 50000],
        ],
    ]);

    expect($item->fresh()->stock_quantity)->toBe(8);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=sale_decreases_stock_when_confirmed`
Expected: FAIL because service logic is missing.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

DB::transaction(function () use ($payload) {
    $sale = Sale::create([
        'user_id' => $payload['user_id'],
        'sale_number' => $payload['sale_number'],
        'sale_date' => now(),
        'total_amount' => 0,
        'notes' => $payload['notes'] ?? null,
        'status' => 'confirmed',
    ]);

    foreach ($payload['items'] as $row) {
        $item = Item::lockForUpdate()->findOrFail($row['item_id']);
        $item->decrement('stock_quantity', $row['quantity']);
        $sale->items()->create($row);
        StockMovement::create([
            'item_id' => $item->id,
            'movement_type' => 'sale',
            'quantity' => $row['quantity'],
            'reference_type' => Sale::class,
            'reference_id' => $sale->id,
        ]);
    }
});
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=sale_decreases_stock_when_confirmed`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add transactional stock updates"
```

### Task 9: Add order workflow and role-protected status transitions

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/OrderController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Policies/OrderPolicy.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/OrderWorkflowTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('customer can only view own orders', function () {
    $customer = \App\Models\User::factory()->create(['role' => 'customer']);
    $otherCustomer = \App\Models\User::factory()->create(['role' => 'customer']);
    $order = \App\Models\Order::factory()->create(['user_id' => $otherCustomer->id]);

    $this->actingAs($customer)
        ->get("/orders/{$order->id}")
        ->assertForbidden();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=customer_can_only_view_own_orders`
Expected: FAIL because policies and controller checks are incomplete.

- [ ] **Step 3: Write minimal implementation**

```php
public function view(User $user, Order $order): bool
{
    return $user->role !== 'customer' || $order->user_id === $user->id;
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=customer_can_only_view_own_orders`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add order workflow and policies"
```

### Task 10: Generate sales report PDF and protect it by role

**Files:**
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/composer.json`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/ReportController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/ReportService.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/reports/sales.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/SalesReportPdfTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('pegawai can download sales report pdf', function () {
    $user = \App\Models\User::factory()->create(['role' => 'pegawai']);

    $this->actingAs($user)
        ->get('/reports/sales/pdf')
        ->assertOk();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=pegawai_can_download_sales_report_pdf`
Expected: FAIL because report controller and PDF generation are missing.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

use Barryvdh\DomPDF\Facade\Pdf;

public function pdf(Request $request)
{
    $data = $this->reportService->salesBetween($request->date('from'), $request->date('to'));

    return Pdf::loadView('reports.sales', $data)->download('sales-report.pdf');
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=pegawai_can_download_sales_report_pdf`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add pdf sales report"
```

### Task 11: Add seed data, navigation polish, and final security pass

**Files:**
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/database/seeders/DatabaseSeeder.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/factories/UserFactory.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/factories/CategoryFactory.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/database/factories/ItemFactory.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/layouts/app.blade.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/dashboard.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/SmokeTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('seeded admin exists after db seed', function () {
    $this->seed();

    expect(\App\Models\User::where('role', 'administrator')->exists())->toBeTrue();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=seeded_admin_exists_after_db_seed`
Expected: FAIL if seeding is incomplete.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

User::factory()->create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'role' => 'administrator',
]);
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=seeded_admin_exists_after_db_seed`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "chore: finish seeding and polish"
```

### Task 12: Add user master management and profile editing

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/UserController.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/ProfileController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/StoreUserRequest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/UpdateUserRequest.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/Auth/UpdateProfileInformationRequest.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/users/index.blade.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/profile/edit.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/UserManagementTest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/ProfilePhotoTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('administrator can create a pegawai user', function () {
    $admin = \App\Models\User::factory()->create(['role' => 'administrator']);

    $this->actingAs($admin)
        ->post('/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'role' => 'pegawai',
        ])
        ->assertRedirect();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=administrator_can_create_a_pegawai_user`
Expected: FAIL because user master routes and controller are missing.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

public function store(StoreUserRequest $request)
{
    User::create([
        'name' => $request->string('name'),
        'email' => $request->string('email'),
        'password' => bcrypt($request->string('password')),
        'role' => $request->string('role'),
    ]);

    return redirect()->route('users.index');
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=administrator_can_create_a_pegawai_user`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add user management and profile editing"
```

### Task 13: Add sales and purchase transaction screens

**Files:**
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/SaleController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/PurchaseController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/StoreSaleRequest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/StorePurchaseRequest.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/sales/create.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/purchases/create.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/SaleTransactionTest.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/PurchaseTransactionTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('pegawai can submit a sale from the form', function () {
    $pegawai = \App\Models\User::factory()->create(['role' => 'pegawai']);
    $item = \App\Models\Item::factory()->create(['stock_quantity' => 10]);

    $this->actingAs($pegawai)
        ->post('/sales', [
            'sale_date' => now()->toDateString(),
            'items' => [
                ['item_id' => $item->id, 'quantity' => 2, 'unit_price' => 50000],
            ],
        ])
        ->assertRedirect();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=pegawai_can_submit_a_sale_from_the_form`
Expected: FAIL because controller routes and forms are missing.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

public function store(StoreSaleRequest $request, SaleService $saleService)
{
    $saleService->create($request->validated() + ['user_id' => $request->user()->id]);

    return redirect()->route('sales.index');
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=pegawai_can_submit_a_sale_from_the_form`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add sales and purchase screens"
```

### Task 14: Add PO approval, rejection, and fulfillment transitions

**Files:**
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Controllers/OrderController.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Http/Requests/UpdateOrderStatusRequest.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/app/Services/OrderService.php`
- Modify: `/Users/aaron/Documents/PORTO/UAS_PSP/routes/web.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/resources/views/orders/index.blade.php`
- Create: `/Users/aaron/Documents/PORTO/UAS_PSP/tests/Feature/OrderStatusTransitionTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

test('pegawai can approve submitted order', function () {
    $pegawai = \App\Models\User::factory()->create(['role' => 'pegawai']);
    $order = \App\Models\Order::factory()->create(['status' => 'submitted']);

    $this->actingAs($pegawai)
        ->patch("/orders/{$order->id}/status", ['status' => 'approved'])
        ->assertRedirect();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=pegawai_can_approve_submitted_order`
Expected: FAIL because status transition endpoint is missing.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
{
    $this->orderService->transition($order, $request->string('status'));

    return redirect()->route('orders.index');
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=pegawai_can_approve_submitted_order`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add po status transitions"
```
