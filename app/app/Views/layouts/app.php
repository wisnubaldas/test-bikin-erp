<?php
    $user      = $user ?? session('user');
    $pageTitle = $title ?? 'Belekok ERP Mini';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <h1>Belekok ERP</h1>
        <nav>
            <a href="<?= base_url('dashboard') ?>" class="<?= url_is('dashboard') || url_is('/') ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= base_url('items') ?>" class="<?= url_is('items*') ? 'active' : '' ?>">Master Items</a>
            <a href="<?= base_url('warehouses') ?>" class="<?= url_is('warehouses*') ? 'active' : '' ?>">Master Gudang</a>
            <a href="<?= base_url('suppliers') ?>" class="<?= url_is('suppliers*') ? 'active' : '' ?>">Master Supplier</a>
            <a href="<?= base_url('customers') ?>" class="<?= url_is('customers*') ? 'active' : '' ?>">Master Customer</a>
            <a href="<?= base_url('purchase-orders') ?>" class="<?= url_is('purchase-orders*') ? 'active' : '' ?>">Purchase Order</a>
            <a href="<?= base_url('goods-receipts') ?>" class="<?= url_is('goods-receipts*') ? 'active' : '' ?>">Goods Receipt</a>
            <a href="<?= base_url('sales-orders') ?>" class="<?= url_is('sales-orders*') ? 'active' : '' ?>">Sales Order</a>
            <a href="<?= base_url('deliveries') ?>" class="<?= url_is('deliveries*') ? 'active' : '' ?>">Delivery</a>
        </nav>
        <a href="<?= base_url('logout') ?>" class="logout">Logout</a>
        <?php if ($user): ?>
            <div style="margin-top: 16px; font-size: 13px; color: #93c5fd;">
                <?= esc($user['full_name'] ?? $user['username']) ?><br>
                <span style="color: #bfdbfe;"><?= esc(strtoupper($user['role_slug'] ?? '')) ?></span>
            </div>
        <?php endif; ?>
    </aside>

    <main class="content">
        <header>
            <h2 class="title"><?= esc($pageTitle) ?></h2>
        </header>

        <?= view('partials/flash_messages') ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>

<script src="<?= base_url('assets/js/app.js') ?>" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
