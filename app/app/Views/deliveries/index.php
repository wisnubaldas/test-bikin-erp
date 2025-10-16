<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <a class="button" href="<?= base_url('deliveries/create') ?>">Buat Delivery Order</a>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nomor DO</th>
            <th>Sales Order</th>
            <th>Customer</th>
            <th>Gudang</th>
            <th>Status</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($deliveries as $delivery): ?>
            <tr>
                <td><?= esc($delivery['delivery_number']) ?></td>
                <td><?= esc($delivery['so_number']) ?></td>
                <td><?= esc($delivery['customer_name']) ?></td>
                <td><?= esc($delivery['warehouse_name']) ?></td>
                <td>
                    <?php
                        $statusClass = match ($delivery['status']) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'pending'  => 'warning',
                            default    => '',
                        };
                    ?>
                    <span class="badge <?= $statusClass ?>"><?= strtoupper($delivery['status']) ?></span>
                </td>
                <td><?= date('d M Y H:i', strtotime($delivery['created_at'])) ?></td>
                <td>
                    <a class="button secondary" href="<?= base_url('deliveries/' . $delivery['id']) ?>">Detail</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
