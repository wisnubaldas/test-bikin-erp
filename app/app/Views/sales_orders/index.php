<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <a class="button" href="<?= base_url('sales-orders/create') ?>">Buat Sales Order</a>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nomor SO</th>
            <th>Customer</th>
            <th>Gudang</th>
            <th>Total</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= esc($order['so_number']) ?></td>
                <td><?= esc($order['customer_name']) ?></td>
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
                <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                <td>
                    <a class="button secondary" href="<?= base_url('sales-orders/' . $order['id']) ?>">Detail</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
