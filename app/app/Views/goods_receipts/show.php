<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card">
    <h3 style="margin-top:0;">Informasi Goods Receipt</h3>
    <div class="form-grid two" style="margin-top:16px;">
        <div>
            <strong>Nomor GRN</strong>
            <p><?= esc($receipt['grn_number']) ?></p>
        </div>
        <div>
            <strong>Status</strong>
            <?php
                $statusClass = match ($receipt['status']) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    'pending'  => 'warning',
                    default    => '',
                };
            ?>
            <p><span class="badge <?= $statusClass ?>"><?= strtoupper($receipt['status']) ?></span></p>
        </div>
        <div>
            <strong>Purchase Order</strong>
            <p><?= esc($receipt['po_number']) ?></p>
        </div>
        <div>
            <strong>Supplier</strong>
            <p><?= esc($receipt['supplier_name']) ?></p>
        </div>
        <div>
            <strong>Gudang</strong>
            <p><?= esc($receipt['warehouse_name']) ?></p>
        </div>
        <?php if (! empty($receipt['receiver_name'])): ?>
            <div>
                <strong>Diterima oleh</strong>
                <p><?= esc($receipt['receiver_name']) ?></p>
            </div>
        <?php endif; ?>
        <div>
            <strong>Total Nilai</strong>
            <p>Rp <?= number_format($receipt['total_amount'], 0, ',', '.') ?></p>
        </div>
        <div>
            <strong>Tanggal Dibuat</strong>
            <p><?= date('d M Y H:i', strtotime($receipt['created_at'])) ?></p>
        </div>
        <?php if ($receipt['approved_at']): ?>
            <div>
                <strong>Disetujui oleh</strong>
                <p><?= esc($receipt['approver_name'] ?? '-') ?></p>
            </div>
            <div>
                <strong>Tanggal Persetujuan</strong>
                <p><?= date('d M Y H:i', strtotime($receipt['approved_at'])) ?></p>
            </div>
        <?php endif; ?>
        <?php if ($receipt['notes']): ?>
            <div style="grid-column: span 2;">
                <strong>Catatan</strong>
                <p><?= esc($receipt['notes']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <h3 style="margin-top:0;">Item Diterima</h3>
    <table class="table" style="margin-top:12px;">
        <thead>
        <tr>
            <th>Item</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <strong><?= esc($item['item_name']) ?></strong>
                    <div style="color:#6b7280; font-size:12px;">SKU: <?= esc($item['item_sku'] ?? '') ?></div>
                </td>
                <td><?= number_format($item['quantity'], 2) ?> <?= esc($item['item_unit']) ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($receipt['status'] === 'pending'): ?>
    <div style="margin-top:24px; display:flex; gap:16px;">
        <form action="<?= base_url('goods-receipts/' . $receipt['id'] . '/approve') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="button">Setujui & Tambah Stok</button>
        </form>
        <form action="<?= base_url('goods-receipts/' . $receipt['id'] . '/reject') ?>" method="post" onsubmit="return confirm('Tolak goods receipt ini?');">
            <?= csrf_field() ?>
            <button type="submit" class="button danger">Tolak</button>
        </form>
    </div>
<?php endif; ?>

<div style="margin-top:24px;">
    <a class="button secondary" href="<?= base_url('goods-receipts') ?>">Kembali</a>
</div>
<?= $this->endSection() ?>
