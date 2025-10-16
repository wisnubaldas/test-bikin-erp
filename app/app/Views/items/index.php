<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <button class="button" id="add-item-btn" data-modal-target="item-modal">Tambah Item</button>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nama</th>
            <th>Unit</th>
            <th>Minimum</th>
            <?php foreach ($warehouses as $warehouse): ?>
                <th><?= esc($warehouse['code']) ?></th>
            <?php endforeach; ?>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= esc($item['sku']) ?></td>
                <td>
                    <div><?= esc($item['name']) ?></div>
                    <small style="color:#6b7280;"><?= esc($item['description']) ?></small>
                </td>
                <td><?= esc($item['unit']) ?></td>
                <td><?= number_format($item['minimum_stock'], 2) ?></td>
                <?php foreach ($warehouses as $warehouse): ?>
                    <?php $qty = $stockIndex[$item['id']][$warehouse['id']] ?? 0; ?>
                    <td><?= number_format($qty, 2) ?></td>
                <?php endforeach; ?>
                <td style="display:flex; gap:8px;">
                    <button class="button secondary btn-edit-item" data-id="<?= $item['id'] ?>">Edit</button>
                    <button class="button danger btn-delete-item" data-id="<?= $item['id'] ?>">Hapus</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="item-modal">
    <div class="modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h2 id="item-modal-title">Tambah Item</h2>
            <button class="button secondary" type="button" data-close-modal>&times;</button>
        </div>
        <form id="item-form" action="<?= base_url('items') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="item_id" id="item_id">
            <div class="form-grid">
                <div class="form-grid two">
                    <div>
                        <label for="sku">SKU</label>
                        <input type="text" id="sku" name="sku" required>
                    </div>
                    <div>
                        <label for="unit">Unit</label>
                        <input type="text" id="unit" name="unit" value="pcs" required>
                    </div>
                </div>
                <div>
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div>
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="2"></textarea>
                </div>
                <div class="form-grid two">
                    <div>
                        <label for="minimum_stock">Minimum Stok</label>
                        <input type="number" step="0.01" id="minimum_stock" name="minimum_stock" value="0">
                    </div>
                    <div>
                        <label for="default_purchase_price">Harga Beli</label>
                        <input type="number" step="0.01" id="default_purchase_price" name="default_purchase_price" value="0">
                    </div>
                </div>
                <div>
                    <label for="default_sale_price">Harga Jual</label>
                    <input type="number" step="0.01" id="default_sale_price" name="default_sale_price" value="0">
                </div>
                <div>
                    <label>Stok Awal per Gudang</label>
                    <div class="input-group-inline">
                        <?php foreach ($warehouses as $warehouse): ?>
                            <div>
                                <small><?= esc($warehouse['name']) ?></small>
                                <input type="number" step="0.01" name="stock_<?= $warehouse['id'] ?>" value="0">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:12px;">
                    <button class="button secondary" type="button" data-close-modal>Batal</button>
                    <button class="button" type="submit">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        const baseUrl = '<?= base_url() ?>';
        const form = document.getElementById('item-form');
        const modalTitle = document.getElementById('item-modal-title');
        const itemIdInput = document.getElementById('item_id');

        const resetForm = () => {
            form.reset();
            itemIdInput.value = '';
        };

        const fillForm = (item) => {
            itemIdInput.value = item.item.id;
            document.getElementById('sku').value = item.item.sku;
            document.getElementById('name').value = item.item.name;
            document.getElementById('description').value = item.item.description || '';
            document.getElementById('unit').value = item.item.unit;
            document.getElementById('minimum_stock').value = item.item.minimum_stock;
            document.getElementById('default_purchase_price').value = item.item.default_purchase_price;
            document.getElementById('default_sale_price').value = item.item.default_sale_price;

            item.stocks.forEach((stock) => {
                const input = form.querySelector(`[name="stock_${stock.warehouse_id}"]`);
                if (input) {
                    input.value = stock.quantity;
                }
            });
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const isUpdate = Boolean(itemIdInput.value);
            const action = isUpdate
                ? `${baseUrl}/items/${itemIdInput.value}`
                : `${baseUrl}/items`;

            form.action = action;

            App.submitForm(form, {
                onSuccess: () => window.location.reload(),
                onError: (result) => {
                    const messages = result && result.errors
                        ? Object.values(result.errors).join('\\n')
                        : (result && result.message) || 'Validasi gagal.';
                    alert(messages);
                }
            });
        });

        document.getElementById('add-item-btn').addEventListener('click', () => {
            resetForm();
            modalTitle.textContent = 'Tambah Item';
            form.action = `${baseUrl}/items`;
            App.openModal('item-modal');
        });

        document.querySelectorAll('.btn-edit-item').forEach((button) => {
            button.addEventListener('click', async () => {
                resetForm();
                const id = button.getAttribute('data-id');
                const response = await fetch(`${baseUrl}/items/${id}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (!response.ok) {
                    alert('Gagal mengambil data item.');
                    return;
                }

                const data = await response.json();
                fillForm(data.data);
                modalTitle.textContent = 'Edit Item';
                form.action = `${baseUrl}/items/${id}`;
                App.openModal('item-modal');
            });
        });

        document.querySelectorAll('.btn-delete-item').forEach((button) => {
            button.addEventListener('click', async () => {
                if (!confirm('Hapus item ini?')) {
                    return;
                }

                const id = button.getAttribute('data-id');
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch(`${baseUrl}/items/${id}/delete`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json().catch(() => null);

                if (response.ok) {
                    window.location.reload();
                    return;
                }

                alert((result && result.message) || 'Tidak dapat menghapus item.');
            });
        });
    })();
</script>
<?= $this->endSection() ?>
