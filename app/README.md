## Belekok ERP Mini

A CodeIgniter 4 web application that covers basic procurement, warehouse, and sales workflows, built for the Belekok interview exercise.

### Features

- **Authentication & Roles**
  - Session-based login.
  - Roles: `admin`, `manager`, `staff`.
  - Master data (items, warehouses, suppliers, customers) secured for admin/manager only.
  - Staff can create transactions but cannot approve Purchase Orders ≥ Rp10.000.000.
- **Master Data**
  - CRUD for Items, Warehouses, Suppliers, Customers.
  - Multi warehouse stock tracking per item with minimum stock thresholds.
- **Transactions**
  - Purchase Order → Goods Receipt workflow, including approval rules and automatic stock increases.
  - Sales Order → Delivery workflow, with stock validations and automatic stock reductions.
  - Stock movements are recorded for GRN and Delivery approvals.
- **Dashboard**
  - Summary cards for master data and approved transactions.
  - Low stock warnings (per minimum stock setting).
- **Frontend**
  - Vanilla JS for modal handling, AJAX form submission, dynamic transaction item tables, and stock warnings.

### Requirements

- PHP 8.1+
- MySQL/MariaDB
- Composer

### Quick Start

1. **Install dependencies**
   ```bash
   composer install
   ```

2. **Environment**
   ```bash
   cp env .env
   ```
   Edit `.env` to match local setup (defaults are already set to `belekok` database, user `root`, no password).

3. **Database**
   ```bash
   php spark migrate
   php spark db:seed MasterSeeder
   ```

4. **Run**
   ```bash
   php spark serve
   ```
   Visit http://localhost:8080

### Seeded Accounts

| Role   | Username | Password   |
|--------|----------|------------|
| Admin  | admin    | Admin@123  |
| Manager| manager  | Manager@123|
| Staff  | staff    | Staff@123  |

### Project Structure Highlights

```
app/
 ├─ Controllers/        # Auth, dashboard, master data, transactions
 ├─ Models/             # ORM models for all tables
 ├─ Database/
 │   ├─ Migrations/     # Schema definitions
 │   └─ Seeds/          # MasterSeeder + sample data
 ├─ Views/
 │   ├─ layouts/        # Layout template
 │   ├─ partials/       # Flash messages
 │   ├─ items/, suppliers/, customers/, warehouses/
 │   ├─ purchase_orders/, goods_receipts/
 │   ├─ sales_orders/, deliveries/
 │   └─ dashboard/
public/
 └─ assets/             # Vanilla JS + CSS
```

### Testing the Flow

1. Login as **staff** and create a Purchase Order (< 10M to self-approve, ≥ 10M to test role restriction).
2. Switch to **manager** (or admin) to approve high value PO, then create Goods Receipt.
3. Create a Sales Order and approve it.
4. Create Delivery Order from approved SO; attempt to approve with insufficient stock to see validation.
5. Check Dashboard for low stock notifications and transaction counts.

### Optional Enhancements (Not Implemented)

- Detailed reporting (stock card, top-selling products, aging stock).
- External API endpoints and export to Excel/PDF.
- Real-time notifications beyond dashboard warnings.

These can be layered on top of the existing schema and controllers.

---
Happy testing! 🎯
