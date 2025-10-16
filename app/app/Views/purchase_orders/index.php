<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <a class="button" href="<?= base_url('purchase-orders/create') ?>">Buat Purchase Order</a>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nomor PO</th>
            <th>Supplier</th>
            <th>Gudang</th>
            <th>Total Nilai</th>
            <th>Status</th>
            <th>Approval</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= esc($order['po_number']) ?></td>
                <td><?= esc($order['supplier_name']) ?></td>
                <td><?= esc($order['warehouse_name']) ?></td>
                <td>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                <td>
                    <?php
                        $statusClass = match ($order['status']) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'pending'  => 'warning',
                            default    => '',
                        };
                    ?>
                    <span class="badge <?= $statusClass ?>"><?= strtoupper($order['status']) ?></span>
                </td>
                <td>
                    <?php if ((int) $order['approval_required'] === 1): ?>
                        <span class="badge danger">Manager</span>
                    <?php else: ?>
                        <span class="badge">Staff</span>
                    <?php endif; ?>
                </td>
                <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                <td>
                    <a class="button secondary" href="<?= base_url('purchase-orders/' . $order['id']) ?>">Detail</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
