<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <button class="button" id="add-supplier-btn" data-modal-target="supplier-modal">Tambah Supplier</button>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nama</th>
            <th>Kontak</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>NPWP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($suppliers as $supplier): ?>
            <tr>
                <td><?= esc($supplier['name']) ?></td>
                <td><?= esc($supplier['contact_name']) ?></td>
                <td><?= esc($supplier['email']) ?></td>
                <td><?= esc($supplier['phone']) ?></td>
                <td><?= esc($supplier['tax_number']) ?></td>
                <td><?= esc($supplier['address']) ?></td>
                <td style="display:flex; gap:8px;">
                    <button
                        class="button secondary btn-edit-supplier"
                        data-supplier='<?= esc(json_encode($supplier), 'raw') ?>'
                    >Edit</button>
                    <button class="button danger btn-delete-supplier" data-id="<?= $supplier['id'] ?>">Hapus</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="supplier-modal">
    <div class="modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h2 id="supplier-modal-title">Tambah Supplier</h2>
            <button class="button secondary" type="button" data-close-modal>&times;</button>
        </div>
        <form id="supplier-form" action="<?= base_url('suppliers') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="supplier_id" id="supplier_id">
            <div class="form-grid">
                <div>
                    <label for="supplier-name">Nama Perusahaan</label>
                    <input type="text" id="supplier-name" name="name" required>
                </div>
                <div class="form-grid two">
                    <div>
                        <label for="contact_name">Nama Kontak</label>
                        <input type="text" id="contact_name" name="contact_name">
                    </div>
                    <div>
                        <label for="supplier-phone">Telepon</label>
                        <input type="text" id="supplier-phone" name="phone">
                    </div>
                </div>
                <div class="form-grid two">
                    <div>
                        <label for="supplier-email">Email</label>
                        <input type="email" id="supplier-email" name="email">
                    </div>
                    <div>
                        <label for="tax_number">NPWP</label>
                        <input type="text" id="tax_number" name="tax_number">
                    </div>
                </div>
                <div>
                    <label for="supplier-address">Alamat</label>
                    <textarea id="supplier-address" name="address" rows="2"></textarea>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:12px;">
                    <button type="button" class="button secondary" data-close-modal>Batal</button>
                    <button type="submit" class="button">Simpan</button>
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
        const form = document.getElementById('supplier-form');
        const idInput = document.getElementById('supplier_id');
        const modalTitle = document.getElementById('supplier-modal-title');

        const resetForm = () => {
            form.reset();
            idInput.value = '';
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const isUpdate = Boolean(idInput.value);
            form.action = isUpdate
                ? `${baseUrl}/suppliers/${idInput.value}`
                : `${baseUrl}/suppliers`;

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

        document.getElementById('add-supplier-btn').addEventListener('click', () => {
            resetForm();
            modalTitle.textContent = 'Tambah Supplier';
            form.action = `${baseUrl}/suppliers`;
            App.openModal('supplier-modal');
        });

        document.querySelectorAll('.btn-edit-supplier').forEach((button) => {
            button.addEventListener('click', () => {
                resetForm();
                const data = JSON.parse(button.getAttribute('data-supplier'));
                idInput.value = data.id;
                document.getElementById('supplier-name').value = data.name;
                document.getElementById('contact_name').value = data.contact_name || '';
                document.getElementById('supplier-phone').value = data.phone || '';
                document.getElementById('supplier-email').value = data.email || '';
                document.getElementById('tax_number').value = data.tax_number || '';
                document.getElementById('supplier-address').value = data.address || '';

                modalTitle.textContent = 'Edit Supplier';
                form.action = `${baseUrl}/suppliers/${data.id}`;
                App.openModal('supplier-modal');
            });
        });

        document.querySelectorAll('.btn-delete-supplier').forEach((button) => {
            button.addEventListener('click', async () => {
                if (!confirm('Hapus supplier ini?')) {
                    return;
                }

                const id = button.getAttribute('data-id');
                const response = await fetch(`${baseUrl}/suppliers/${id}/delete`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json().catch(() => null);

                if (response.ok) {
                    window.location.reload();
                    return;
                }

                alert((result && result.message) || 'Tidak dapat menghapus supplier.');
            });
        });
    })();
</script>
<?= $this->endSection() ?>
