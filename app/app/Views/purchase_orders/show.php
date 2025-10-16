<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card">
    <h3 style="margin-top:0;">Informasi Purchase Order</h3>
    <div class="form-grid two" style="margin-top:16px;">
        <div>
            <strong>Nomor PO</strong>
            <p><?= esc($order['po_number']) ?></p>
        </div>
        <div>
            <strong>Status</strong>
            <?php
                $statusClass = match ($order['status']) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    'pending'  => 'warning',
                    default    => '',
                };
            ?>
            <p><span class="badge <?= $statusClass ?>"><?= strtoupper($order['status']) ?></span></p>
        </div>
        <div>
            <strong>Supplier</strong>
            <p><?= esc($order['supplier_name']) ?></p>
        </div>
        <div>
            <strong>Gudang</strong>
            <p><?= esc($order['warehouse_name']) ?></p>
        </div>
        <div>
            <strong>Diajukan oleh</strong>
            <p><?= esc($order['requester_name']) ?></p>
        </div>
        <div>
            <strong>Total Nilai</strong>
            <p>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
        </div>
        <div>
            <strong>Approval</strong>
            <p>
                <?php if ((int) $order['approval_required'] === 1): ?>
                    <span class="badge danger">Butuh Admin/Manager</span>
                <?php else: ?>
                    <span class="badge">Bisa oleh Staff</span>
                <?php endif; ?>
            </p>
        </div>
        <div>
            <strong>Tanggal Dibuat</strong>
            <p><?= date('d M Y H:i', strtotime($order['created_at'])) ?></p>
        </div>
        <?php if ($order['approved_at']): ?>
            <div>
                <strong>Disetujui oleh</strong>
                <p><?= esc($order['approver_name'] ?? '-') ?></p>
            </div>
            <div>
                <strong>Tanggal Persetujuan</strong>
                <p><?= date('d M Y H:i', strtotime($order['approved_at'])) ?></p>
            </div>
        <?php endif; ?>
        <?php if ($order['notes']): ?>
            <div class="form-grid" style="grid-column: span 2;">
                <strong>Catatan</strong>
                <p><?= esc($order['notes']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <h3 style="margin-top:0;">Item</h3>
    <table class="table" style="margin-top:12px;">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nama</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= esc($item['item_sku'] ?? '') ?></td>
                <td>
                    <?= esc($item['item_name']) ?>
                    <?php if (! empty($item['description'])): ?>
                        <div style="color:#6b7280; font-size:12px;"><?= esc($item['description']) ?></div>
                    <?php endif; ?>
                </td>
                <td><?= number_format($item['quantity'], 2) ?> <?= esc($item['item_unit']) ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
    $isPending = $order['status'] === 'pending';
    $staffBlocked = $isPending && ! $allowApprove && ($user['role_slug'] ?? '') === 'staff' && (int) $order['approval_required'] === 1;
?>

<?php if ($staffBlocked): ?>
    <div class="alert error" style="margin-top:16px;">
        Nilai PO melebihi Rp 10.000.000. Silakan minta persetujuan Admin/Manager.
    </div>
<?php endif; ?>

<?php if ($isPending && $allowApprove): ?>
    <div style="margin-top:24px; display:flex; gap:16px;">
        <form action="<?= base_url('purchase-orders/' . $order['id'] . '/approve') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="button">Setujui</button>
        </form>
        <form action="<?= base_url('purchase-orders/' . $order['id'] . '/reject') ?>" method="post" onsubmit="return confirm('Tolak purchase order ini?');">
            <?= csrf_field() ?>
            <button type="submit" class="button danger">Tolak</button>
        </form>
    </div>
<?php endif; ?>

<?php if ($order['status'] === 'approved'): ?>
    <div style="margin-top:24px;">
        <a class="button" href="<?= base_url('goods-receipts/create?po=' . $order['id']) ?>">Buat Goods Receipt</a>
    </div>
<?php endif; ?>

<div style="margin-top:24px;">
    <a class="button secondary" href="<?= base_url('purchase-orders') ?>">Kembali</a>
</div>
<?= $this->endSection() ?>
