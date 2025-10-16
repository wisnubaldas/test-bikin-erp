<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <a class="button" href="<?= base_url('goods-receipts/create') ?>">Buat Goods Receipt</a>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nomor GRN</th>
            <th>PO</th>
            <th>Supplier</th>
            <th>Gudang</th>
            <th>Total</th>
            <th>Status</th>
            <th>Diterima</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($receipts as $receipt): ?>
            <tr>
                <td><?= esc($receipt['grn_number']) ?></td>
                <td><?= esc($receipt['po_number']) ?></td>
                <td><?= esc($receipt['supplier_name']) ?></td>
                <td><?= esc($receipt['warehouse_name']) ?></td>
                <td>Rp <?= number_format($receipt['total_amount'], 0, ',', '.') ?></td>
                <td>
                    <?php
                        $statusClass = match ($receipt['status']) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'pending'  => 'warning',
                            default    => '',
                        };
                    ?>
                    <span class="badge <?= $statusClass ?>"><?= strtoupper($receipt['status']) ?></span>
                </td>
                <td><?= date('d M Y H:i', strtotime($receipt['created_at'])) ?></td>
                <td>
                    <a class="button secondary" href="<?= base_url('goods-receipts/' . $receipt['id']) ?>">Detail</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
