<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card">
    <form id="do-form" action="<?= base_url('deliveries') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-grid two">
            <div>
                <label for="sales_order_id">Sales Order</label>
                <select id="sales_order_id" name="sales_order_id" required>
                    <option value="">-- Pilih Sales Order --</option>
                    <?php foreach ($salesOrders as $order): ?>
                        <option value="<?= $order['id'] ?>">
                            <?= esc($order['so_number']) ?> - <?= esc($order['customer_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Informasi Order</label>
                <div id="so-meta" style="padding:12px; background:#f8fafc; border-radius:8px; min-height:48px; color:#475569;">
                    Pilih Sales Order untuk menampilkan detail customer dan gudang.
                </div>
            </div>
        </div>
        <div class="form-grid">
            <div>
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="2"></textarea>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin:24px 0 12px;">
            <h3 style="margin:0;">Detail Pengiriman</h3>
            <span id="so-status" class="badge" style="display:none;"></span>
        </div>

        <div class="card" style="padding:0;">
            <table class="table" id="do-items-table">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty SO</th>
                    <th>Stok Gudang</th>
                    <th>Qty Kirim</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="alert" id="stock-warning" style="display:none; margin-top:16px; background:#fef3c7; color:#92400e;">
            Beberapa item memiliki stok kurang dari jumlah yang akan dikirim. Periksa kembali sebelum menyetujui.
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
            <a class="button secondary" href="<?= base_url('deliveries') ?>">Batal</a>
            <button class="button" type="submit">Simpan Delivery</button>
        </div>
    </form>
</div>

<template id="do-item-template">
    <tr>
        <td class="item-name"></td>
        <td class="item-so-qty"></td>
        <td class="item-stock"></td>
        <td>
            <input type="number" class="item-delivery-qty" min="0" step="0.01" value="0">
        </td>
        <td>
            <button type="button" class="button danger btn-remove-item">Hapus</button>
        </td>
    </tr>
</template>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        const form = document.getElementById('do-form');
        const selectSO = document.getElementById('sales_order_id');
        const metaBox = document.getElementById('so-meta');
        const statusBadge = document.getElementById('so-status');
        const tableBody = document.querySelector('#do-items-table tbody');
        const template = document.getElementById('do-item-template');
        const warning = document.getElementById('stock-warning');

        const reassignNames = () => {
            tableBody.querySelectorAll('tr').forEach((row, index) => {
                row.querySelector('.item-hidden-id').name = `items[${index}][item_id]`;
                row.querySelector('.item-delivery-qty').name = `items[${index}][quantity]`;
            });
        };

        const updateWarning = () => {
            let hasWarning = false;
            tableBody.querySelectorAll('tr').forEach((row) => {
                const stock = parseFloat(row.dataset.stock || 0);
                const qty = parseFloat(row.querySelector('.item-delivery-qty').value || 0);
                if (qty > stock) {
                    hasWarning = true;
                }
            });
            warning.style.display = hasWarning ? 'block' : 'none';
        };

        const addRow = (itemData) => {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('tr');
            row.dataset.stock = itemData.current_stock ?? 0;

            const nameCell = row.querySelector('.item-name');
            nameCell.innerHTML = `<strong>${itemData.item_name}</strong><div style="color:#6b7280; font-size:12px;">SKU: ${itemData.item_sku}</div>`;

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.classList.add('item-hidden-id');
            hiddenInput.value = itemData.item_id;
            nameCell.appendChild(hiddenInput);

            row.querySelector('.item-so-qty').textContent = `${itemData.quantity.toLocaleString('id-ID')} ${itemData.item_unit || ''}`;
            row.querySelector('.item-stock').textContent = `${(itemData.current_stock ?? 0).toLocaleString('id-ID')} ${itemData.item_unit || ''}`;

            const qtyInput = row.querySelector('.item-delivery-qty');
            qtyInput.value = itemData.quantity;
            qtyInput.addEventListener('input', updateWarning);

            row.querySelector('.btn-remove-item').addEventListener('click', () => {
                row.remove();
                reassignNames();
                updateWarning();
            });

            tableBody.appendChild(row);
            reassignNames();
            updateWarning();
        };

        const resetTable = () => {
            tableBody.innerHTML = '';
            updateWarning();
        };

        const loadSalesOrder = async (id) => {
            if (!id) {
                resetTable();
                metaBox.textContent = 'Pilih Sales Order untuk menampilkan detail customer dan gudang.';
                statusBadge.style.display = 'none';
                return;
            }

            const response = await fetch(`${'<?= base_url('sales-orders') ?>'}/${id}/items`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                alert('Gagal mengambil detail Sales Order.');
                return;
            }

            const data = await response.json();
            const order = data.data.order;
            const items = data.data.items;

            metaBox.innerHTML = `<div><strong>Customer:</strong> ${order.customer_name}</div><div><strong>Gudang:</strong> ${order.warehouse_name}</div>`;
            statusBadge.style.display = 'inline-block';
            statusBadge.textContent = `Status: ${order.status.toUpperCase()}`;
            statusBadge.className = `badge ${order.status === 'approved' ? 'success' : 'warning'}`;

            resetTable();
            items.forEach((item) => {
                addRow({
                    item_id: item.item_id,
                    item_name: item.item_name,
                    item_sku: item.item_sku ?? '',
                    item_unit: item.item_unit ?? '',
                    quantity: parseFloat(item.quantity),
                    current_stock: parseFloat(item.current_stock ?? 0),
                });
            });
        };

        selectSO.addEventListener('change', (event) => {
            loadSalesOrder(event.target.value);
        });

        <?php if ($this->request->getGet('so')): ?>
        loadSalesOrder('<?= esc($this->request->getGet('so')) ?>');
        selectSO.value = '<?= esc($this->request->getGet('so')) ?>';
        <?php endif; ?>

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (tableBody.querySelectorAll('tr').length === 0) {
                alert('Tidak ada item yang dikirim.');
                return;
            }

            App.submitForm(form, {
                onSuccess: (result) => {
                    const redirect = result && result.redirect ? result.redirect : '<?= base_url('deliveries') ?>';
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
