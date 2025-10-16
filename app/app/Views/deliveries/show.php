<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card">
    <h3 style="margin-top:0;">Informasi Delivery Order</h3>
    <div class="form-grid two" style="margin-top:16px;">
        <div>
            <strong>Nomor DO</strong>
            <p><?= esc($delivery['delivery_number']) ?></p>
        </div>
        <div>
            <strong>Status</strong>
            <?php
                $statusClass = match ($delivery['status']) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    'pending'  => 'warning',
                    default    => '',
                };
            ?>
            <p><span class="badge <?= $statusClass ?>"><?= strtoupper($delivery['status']) ?></span></p>
        </div>
        <div>
            <strong>Sales Order</strong>
            <p><?= esc($delivery['so_number']) ?></p>
        </div>
        <div>
            <strong>Customer</strong>
            <p><?= esc($delivery['customer_name']) ?></p>
        </div>
        <div>
            <strong>Gudang</strong>
            <p><?= esc($delivery['warehouse_name']) ?></p>
        </div>
        <div>
            <strong>Dibuat oleh</strong>
            <p><?= esc($delivery['delivered_by_name'] ?? '-') ?></p>
        </div>
        <div>
            <strong>Tanggal Dibuat</strong>
            <p><?= date('d M Y H:i', strtotime($delivery['created_at'])) ?></p>
        </div>
        <?php if ($delivery['approved_at']): ?>
            <div>
                <strong>Disetujui oleh</strong>
                <p><?= esc($delivery['approver_name'] ?? '-') ?></p>
            </div>
            <div>
                <strong>Tanggal Persetujuan</strong>
                <p><?= date('d M Y H:i', strtotime($delivery['approved_at'])) ?></p>
            </div>
        <?php endif; ?>
        <?php if ($delivery['notes']): ?>
            <div style="grid-column: span 2;">
                <strong>Catatan</strong>
                <p><?= esc($delivery['notes']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <h3 style="margin-top:0;">Item Dikirim</h3>
    <table class="table" style="margin-top:12px;">
        <thead>
        <tr>
            <th>Item</th>
            <th>Qty Kirim</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <strong><?= esc($item['item_name']) ?></strong>
                    <div style="color:#6b7280; font-size:12px;">SKU: <?= esc($item['item_sku'] ?? '') ?></div>
                </td>
                <td><?= number_format($item['quantity'], 2) ?> <?= esc($item['item_unit'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($delivery['status'] === 'pending'): ?>
    <div style="margin-top:24px; display:flex; gap:16px;">
        <form action="<?= base_url('deliveries/' . $delivery['id'] . '/approve') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="button">Setujui & Kurangi Stok</button>
        </form>
        <form action="<?= base_url('deliveries/' . $delivery['id'] . '/reject') ?>" method="post" onsubmit="return confirm('Tolak delivery order ini?');">
            <?= csrf_field() ?>
            <button type="submit" class="button danger">Tolak</button>
        </form>
    </div>
<?php endif; ?>

<div style="margin-top:24px;">
    <a class="button secondary" href="<?= base_url('deliveries') ?>">Kembali</a>
</div>
<?= $this->endSection() ?>
