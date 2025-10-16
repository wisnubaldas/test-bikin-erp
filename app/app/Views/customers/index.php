<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <button class="button" id="add-customer-btn" data-modal-target="customer-modal">Tambah Customer</button>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nama</th>
            <th>Kontak</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?= esc($customer['name']) ?></td>
                <td><?= esc($customer['contact_name']) ?></td>
                <td><?= esc($customer['email']) ?></td>
                <td><?= esc($customer['phone']) ?></td>
                <td><?= esc($customer['address']) ?></td>
                <td style="display:flex; gap:8px;">
                    <button
                        class="button secondary btn-edit-customer"
                        data-customer='<?= esc(json_encode($customer), 'raw') ?>'
                    >Edit</button>
                    <button class="button danger btn-delete-customer" data-id="<?= $customer['id'] ?>">Hapus</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="customer-modal">
    <div class="modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h2 id="customer-modal-title">Tambah Customer</h2>
            <button class="button secondary" type="button" data-close-modal>&times;</button>
        </div>
        <form id="customer-form" action="<?= base_url('customers') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="customer_id" id="customer_id">
            <div class="form-grid">
                <div>
                    <label for="customer-name">Nama Perusahaan</label>
                    <input type="text" id="customer-name" name="name" required>
                </div>
                <div class="form-grid two">
                    <div>
                        <label for="customer-contact">Nama Kontak</label>
                        <input type="text" id="customer-contact" name="contact_name">
                    </div>
                    <div>
                        <label for="customer-phone">Telepon</label>
                        <input type="text" id="customer-phone" name="phone">
                    </div>
                </div>
                <div>
                    <label for="customer-email">Email</label>
                    <input type="email" id="customer-email" name="email">
                </div>
                <div>
                    <label for="customer-address">Alamat</label>
                    <textarea id="customer-address" name="address" rows="2"></textarea>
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
        const form = document.getElementById('customer-form');
        const idInput = document.getElementById('customer_id');
        const modalTitle = document.getElementById('customer-modal-title');

        const resetForm = () => {
            form.reset();
            idInput.value = '';
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const isUpdate = Boolean(idInput.value);
            form.action = isUpdate
                ? `${baseUrl}/customers/${idInput.value}`
                : `${baseUrl}/customers`;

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

        document.getElementById('add-customer-btn').addEventListener('click', () => {
            resetForm();
            modalTitle.textContent = 'Tambah Customer';
            form.action = `${baseUrl}/customers`;
            App.openModal('customer-modal');
        });

        document.querySelectorAll('.btn-edit-customer').forEach((button) => {
            button.addEventListener('click', () => {
                resetForm();
                const data = JSON.parse(button.getAttribute('data-customer'));
                idInput.value = data.id;
                document.getElementById('customer-name').value = data.name;
                document.getElementById('customer-contact').value = data.contact_name || '';
                document.getElementById('customer-phone').value = data.phone || '';
                document.getElementById('customer-email').value = data.email || '';
                document.getElementById('customer-address').value = data.address || '';

                modalTitle.textContent = 'Edit Customer';
                form.action = `${baseUrl}/customers/${data.id}`;
                App.openModal('customer-modal');
            });
        });

        document.querySelectorAll('.btn-delete-customer').forEach((button) => {
            button.addEventListener('click', async () => {
                if (!confirm('Hapus customer ini?')) {
                    return;
                }

                const id = button.getAttribute('data-id');
                const response = await fetch(`${baseUrl}/customers/${id}/delete`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json().catch(() => null);

                if (response.ok) {
                    window.location.reload();
                    return;
                }

                alert((result && result.message) || 'Tidak dapat menghapus customer.');
            });
        });
    })();
</script>
<?= $this->endSection() ?>
