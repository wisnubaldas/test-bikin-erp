<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card">
    <form id="so-form" action="<?= base_url('sales-orders') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-grid two">
            <div>
                <label for="customer_id">Customer</label>
                <select id="customer_id" name="customer_id" required>
                    <option value="">-- Pilih Customer --</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>"><?= esc($customer['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="warehouse_id">Gudang Pengiriman</label>
                <select id="warehouse_id" name="warehouse_id" required>
                    <option value="">-- Pilih Gudang --</option>
                    <?php foreach ($warehouses as $warehouse): ?>
                        <option value="<?= $warehouse['id'] ?>"><?= esc($warehouse['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div>
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="2"></textarea>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin:24px 0 12px;">
            <h3 style="margin:0;">Detail Item</h3>
            <button class="button" type="button" id="btn-add-item">Tambah Item</button>
        </div>

        <div class="card" style="padding:0;">
            <table class="table" id="items-table">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div style="margin-top:16px; display:flex; justify-content:flex-end; gap:24px; align-items:center;">
            <strong>Total:</strong>
            <span id="grand-total">Rp 0</span>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
            <a class="button secondary" href="<?= base_url('sales-orders') ?>">Batal</a>
            <button class="button" type="submit">Simpan SO</button>
        </div>
    </form>
</div>

<template id="so-item-template">
    <tr>
        <td>
            <select class="item-select">
                <option value="">-- Pilih Item --</option>
                <?php foreach ($items as $item): ?>
                    <option value="<?= $item['id'] ?>" data-price="<?= $item['default_sale_price'] ?>" data-unit="<?= esc($item['unit']) ?>">
                        <?= esc($item['sku']) ?> - <?= esc($item['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="item-unit" style="color:#6b7280;"></small>
        </td>
        <td>
            <input type="number" class="item-qty" min="0" step="0.01" value="1">
        </td>
        <td>
            <input type="number" class="item-price" min="0" step="0.01" value="0">
        </td>
        <td class="item-subtotal">Rp 0</td>
        <td>
            <button type="button" class="button danger btn-remove-item">Hapus</button>
        </td>
    </tr>
</template>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        const form = document.getElementById('so-form');
        const tableBody = document.querySelector('#items-table tbody');
        const template = document.getElementById('so-item-template');
        const addButton = document.getElementById('btn-add-item');
        const grandTotalLabel = document.getElementById('grand-total');

        const reassignNames = () => {
            tableBody.querySelectorAll('tr').forEach((row, index) => {
                row.querySelector('.item-select').name = `items[${index}][item_id]`;
                row.querySelector('.item-qty').name = `items[${index}][quantity]`;
                row.querySelector('.item-price').name = `items[${index}][price]`;
            });
        };

        const updateSubtotal = (row) => {
            const qty = parseFloat(row.querySelector('.item-qty').value || 0);
            const price = parseFloat(row.querySelector('.item-price').value || 0);
            row.querySelector('.item-subtotal').textContent = `Rp ${(qty * price).toLocaleString('id-ID')}`;
        };

        const updateGrandTotal = () => {
            let total = 0;
            tableBody.querySelectorAll('tr').forEach((row) => {
                const qty = parseFloat(row.querySelector('.item-qty').value || 0);
                const price = parseFloat(row.querySelector('.item-price').value || 0);
                total += qty * price;
            });
            grandTotalLabel.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        };

        const attachEvents = (row) => {
            const select = row.querySelector('.item-select');
            const qtyInput = row.querySelector('.item-qty');
            const priceInput = row.querySelector('.item-price');
            const unitLabel = row.querySelector('.item-unit');

            select.addEventListener('change', () => {
                const selected = select.options[select.selectedIndex];
                const basePrice = parseFloat(selected.dataset.price || 0);
                const unit = selected.dataset.unit || '';
                if (basePrice > 0) {
                    priceInput.value = basePrice;
                }
                unitLabel.textContent = unit ? `Satuan: ${unit}` : '';
                updateSubtotal(row);
                updateGrandTotal();
            });

            qtyInput.addEventListener('input', () => {
                updateSubtotal(row);
                updateGrandTotal();
            });

            priceInput.addEventListener('input', () => {
                updateSubtotal(row);
                updateGrandTotal();
            });

            row.querySelector('.btn-remove-item').addEventListener('click', () => {
                row.remove();
                reassignNames();
                updateGrandTotal();
            });
        };

        const addRow = () => {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('tr');
            tableBody.appendChild(row);
            attachEvents(row);
            reassignNames();
            updateSubtotal(row);
            updateGrandTotal();
        };

        addButton.addEventListener('click', addRow);
        addRow();

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (tableBody.querySelectorAll('tr').length === 0) {
                alert('Tambahkan minimal satu item ke SO.');
                return;
            }

            App.submitForm(form, {
                onSuccess: (result) => {
                    const redirect = result && result.redirect ? result.redirect : '<?= base_url('sales-orders') ?>';
                    window.location.href = redirect;
                },
                onError: (result) => {
                    const messages = result && result.errors
                        ? Object.values(result.errors).join('\\n')
                        : (result && result.message) || 'Validasi gagal.';
                    alert(messages);
                }
            });
        });
    })();
</script>
<?= $this->endSection() ?>
