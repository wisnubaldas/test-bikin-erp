<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card-grid">
    <div class="card">
        <h3>Total Item</h3>
        <p><?= esc($totals['items'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>Total Supplier</h3>
        <p><?= esc($totals['suppliers'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>Total Customer</h3>
        <p><?= esc($totals['customers'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>Gudang Aktif</h3>
        <p><?= esc($totals['warehouses'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>PO Disetujui</h3>
        <p><?= esc($totals['purchaseOrders'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>GRN Disetujui</h3>
        <p><?= esc($totals['goodsReceipts'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>SO Disetujui</h3>
        <p><?= esc($totals['salesOrders'] ?? 0) ?></p>
    </div>
    <div class="card">
        <h3>Delivery</h3>
        <p><?= esc($totals['deliveries'] ?? 0) ?></p>
    </div>
</div>

<?php if (! empty($lowStocks)): ?>
    <div class="card">
        <h3>Peringatan Stok Minimum</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama</th>
                    <th>Stok</th>
                    <th>Minimum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lowStocks as $item): ?>
                    <tr>
                        <td><?= esc($item['sku']) ?></td>
                        <td><?= esc($item['name']) ?></td>
                        <td><?= number_format($item['total_stock'] ?? 0, 2) ?></td>
                        <td><?= number_format($item['minimum_stock'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card">
        <h3>Peringatan Stok Minimum</h3>
        <p>Semua stok aman &gt; minimum.</p>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
