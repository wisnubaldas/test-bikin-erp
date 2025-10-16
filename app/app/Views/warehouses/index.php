<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="toolbar">
    <button class="button" id="add-warehouse-btn" data-modal-target="warehouse-modal">Tambah Gudang</button>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Default</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($warehouses as $warehouse): ?>
            <tr>
                <td><?= esc($warehouse['code']) ?></td>
                <td><?= esc($warehouse['name']) ?></td>
                <td><?= esc($warehouse['address']) ?></td>
                <td>
                    <?php if ((int) $warehouse['is_default'] === 1): ?>
                        <span class="badge success">Default</span>
                    <?php else: ?>
                        <span class="badge">Cadangan</span>
                    <?php endif; ?>
                </td>
                <td style="display:flex; gap:8px;">
                    <button
                        class="button secondary btn-edit-warehouse"
                        data-warehouse='<?= esc(json_encode($warehouse), 'raw') ?>'
                    >Edit</button>
                    <button class="button danger btn-delete-warehouse" data-id="<?= $warehouse['id'] ?>">Hapus</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="warehouse-modal">
    <div class="modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h2 id="warehouse-modal-title">Tambah Gudang</h2>
            <button class="button secondary" type="button" data-close-modal>&times;</button>
        </div>
        <form id="warehouse-form" action="<?= base_url('warehouses') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" id="warehouse_id" name="warehouse_id">
            <div class="form-grid">
                <div class="form-grid two">
                    <div>
                        <label for="code">Kode</label>
                        <input type="text" id="code" name="code" required>
                    </div>
                    <div>
                        <input type="hidden" name="is_default" value="0">
                        <label>
                            <input type="checkbox" id="is_default" name="is_default" value="1">
                            Jadikan default
                        </label>
                    </div>
                </div>
                <div>
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div>
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address" rows="2"></textarea>
                </div>
                <div>
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="2"></textarea>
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
        const form = document.getElementById('warehouse-form');
        const idInput = document.getElementById('warehouse_id');
        const modalTitle = document.getElementById('warehouse-modal-title');

        const resetForm = () => {
            form.reset();
            idInput.value = '';
            document.getElementById('is_default').checked = false;
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const isUpdate = Boolean(idInput.value);
            form.action = isUpdate
                ? `${baseUrl}/warehouses/${idInput.value}`
                : `${baseUrl}/warehouses`;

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

        document.getElementById('add-warehouse-btn').addEventListener('click', () => {
            resetForm();
            modalTitle.textContent = 'Tambah Gudang';
            form.action = `${baseUrl}/warehouses`;
            App.openModal('warehouse-modal');
        });

        document.querySelectorAll('.btn-edit-warehouse').forEach((button) => {
            button.addEventListener('click', () => {
                resetForm();
                const data = JSON.parse(button.getAttribute('data-warehouse'));
                idInput.value = data.id;
                document.getElementById('code').value = data.code;
                document.getElementById('name').value = data.name;
                document.getElementById('address').value = data.address || '';
                document.getElementById('description').value = data.description || '';
                document.getElementById('is_default').checked = Number(data.is_default) === 1;

                modalTitle.textContent = 'Edit Gudang';
                form.action = `${baseUrl}/warehouses/${data.id}`;
                App.openModal('warehouse-modal');
            });
        });

        document.querySelectorAll('.btn-delete-warehouse').forEach((button) => {
            button.addEventListener('click', async () => {
                if (!confirm('Hapus gudang ini?')) {
                    return;
                }

                const id = button.getAttribute('data-id');
                const response = await fetch(`${baseUrl}/warehouses/${id}/delete`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json().catch(() => null);

                if (response.ok) {
                    window.location.reload();
                    return;
                }

                alert((result && result.message) || 'Tidak dapat menghapus gudang.');
            });
        });
    })();
</script>
<?= $this->endSection() ?>
