<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="card">
    <form id="grn-form" action="<?= base_url('goods-receipts') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-grid two">
            <div>
                <label for="purchase_order_id">Purchase Order</label>
                <select id="purchase_order_id" name="purchase_order_id" required>
                    <option value="">-- Pilih PO --</option>
                    <?php foreach ($orders as $order): ?>
                        <option value="<?= $order['id'] ?>" data-supplier="<?= esc($order['supplier_name']) ?>" data-warehouse="<?= esc($order['warehouse_name']) ?>">
                            <?= esc($order['po_number']) ?> - <?= esc($order['supplier_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Informasi Supplier & Gudang</label>
                <div id="po-meta" style="padding:12px; background:#f8fafc; border-radius:8px; min-height:48px; color:#475569;">
                    Pilih PO untuk menampilkan detail supplier dan gudang.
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
            <h3 style="margin:0;">Detail Penerimaan</h3>
            <span id="po-status" class="badge" style="display:none;"></span>
        </div>

        <div class="card" style="padding:0;">
            <table class="table" id="grn-items-table">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty PO</th>
                    <th>Qty Diterima</th>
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
            <span id="grn-grand-total">Rp 0</span>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
            <a class="button secondary" href="<?= base_url('goods-receipts') ?>">Batal</a>
            <button class="button" type="submit">Simpan GRN</button>
        </div>
    </form>
</div>

<template id="grn-item-template">
    <tr>
        <td class="item-name"></td>
        <td class="item-po-qty"></td>
        <td>
            <input type="number" class="item-receive-qty" min="0" step="0.01" value="0">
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
        const form = document.getElementById('grn-form');
        const tableBody = document.querySelector('#grn-items-table tbody');
        const template = document.getElementById('grn-item-template');
        const selectPO = document.getElementById('purchase_order_id');
        const metaBox = document.getElementById('po-meta');
        const poStatus = document.getElementById('po-status');
        const grandTotalLabel = document.getElementById('grn-grand-total');

        const reassignNames = () => {
            tableBody.querySelectorAll('tr').forEach((row, index) => {
                row.dataset.index = index;
                row.querySelector('.item-receive-qty').name = `items[${index}][quantity]`;
                row.querySelector('.item-price').name = `items[${index}][price]`;
                row.querySelector('.item-name-input').name = `items[${index}][item_id]`;
            });
        };

        const updateSubtotal = (row) => {
            const qty = parseFloat(row.querySelector('.item-receive-qty').value || 0);
            const price = parseFloat(row.querySelector('.item-price').value || 0);
            row.querySelector('.item-subtotal').textContent = `Rp ${(qty * price).toLocaleString('id-ID')}`;
        };

        const updateGrandTotal = () => {
            let total = 0;
            tableBody.querySelectorAll('tr').forEach((row) => {
                const qty = parseFloat(row.querySelector('.item-receive-qty').value || 0);
                const price = parseFloat(row.querySelector('.item-price').value || 0);
                total += qty * price;
            });
            grandTotalLabel.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        };

        const addRow = (itemData) => {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('tr');
            const nameCell = row.querySelector('.item-name');

            nameCell.innerHTML = `<strong>${itemData.item_name}</strong><div style="color:#6b7280; font-size:12px;">SKU: ${itemData.item_sku}</div>`;
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.classList.add('item-name-input');
            hiddenInput.value = itemData.item_id;
            nameCell.appendChild(hiddenInput);
            row.querySelector('.item-po-qty').textContent = `${itemData.quantity.toLocaleString('id-ID')} ${itemData.item_unit || ''}`;
            const qtyInput = row.querySelector('.item-receive-qty');
            qtyInput.value = itemData.quantity;
            const priceInput = row.querySelector('.item-price');
            priceInput.value = itemData.price;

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

            tableBody.appendChild(row);
            reassignNames();
            updateSubtotal(row);
            updateGrandTotal();
        };

        const resetTable = () => {
            tableBody.innerHTML = '';
            updateGrandTotal();
        };

        const loadPurchaseOrder = async (poId) => {
            if (!poId) {
                resetTable();
                metaBox.textContent = 'Pilih PO untuk menampilkan detail supplier dan gudang.';
                poStatus.style.display = 'none';
                return;
            }

            const response = await fetch(`${'<?= base_url('purchase-orders') ?>'}/${poId}/items`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                alert('Gagal mengambil detail PO.');
                return;
            }

            const data = await response.json();
            const order = data.data.order;
            const items = data.data.items;

            metaBox.innerHTML = `<div><strong>Supplier:</strong> ${order.supplier_name}</div><div><strong>Gudang:</strong> ${order.warehouse_name}</div>`;
            poStatus.style.display = 'inline-block';
            poStatus.textContent = `Status: ${order.status.toUpperCase()}`;
            poStatus.className = `badge ${order.status === 'approved' ? 'success' : 'warning'}`;

            resetTable();
            items.forEach((item) => {
                addRow({
                    item_id: item.item_id,
                    item_name: item.item_name,
                    item_sku: item.item_sku ?? '',
                    item_unit: item.item_unit ?? '',
                    quantity: parseFloat(item.quantity),
                    price: parseFloat(item.price),
                });
            });
        };

        selectPO.addEventListener('change', (event) => {
            loadPurchaseOrder(event.target.value);
        });

        <?php if ($this->request->getGet('po')): ?>
        loadPurchaseOrder('<?= esc($this->request->getGet('po')) ?>');
        selectPO.value = '<?= esc($this->request->getGet('po')) ?>';
        <?php endif; ?>

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (tableBody.querySelectorAll('tr').length === 0) {
                alert('Tidak ada item yang diterima.');
                return;
            }

            App.submitForm(form, {
                onSuccess: (result) => {
                    const redirect = result && result.redirect ? result.redirect : '<?= base_url('goods-receipts') ?>';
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
