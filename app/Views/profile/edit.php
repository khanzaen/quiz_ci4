<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil me-2 text-primary"></i>Edit Profil Saya</div>
            <div class="card-body p-4">
                <form action="/profile/update" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-12 text-center mb-2">
                            <?php if ($employee['photo']): ?>
                                <img src="/uploads/employees/<?= esc($employee['photo']) ?>" id="photoPreview"
                                     style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:4px solid #eef2ff" alt="foto">
                            <?php else: ?>
                                <div id="photoPreviewPlaceholder"
                                     style="width:90px;height:90px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-weight:800;color:#4f7cff;font-size:2rem;margin:0 auto">
                                    <?= strtoupper(substr($employee['name'], 0, 1)) ?>
                                </div>
                                <img id="photoPreview" style="display:none;width:90px;height:90px;object-fit:cover;border-radius:50%;border:4px solid #eef2ff" alt="preview">
                            <?php endif; ?>
                            <div class="mt-2">
                                <label for="photoInput" class="btn btn-outline-secondary btn-sm" style="cursor:pointer">
                                    <i class="bi bi-camera me-1"></i>Ganti Foto
                                </label>
                                <input type="file" name="photo" id="photoInput" class="d-none" accept="image/*">
                            </div>
                            <div class="text-muted" style="font-size:.75rem">JPG/PNG, maks. 2MB</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= old('name', $employee['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Departemen</label>
                            <input type="text" class="form-control" value="<?= esc($employee['department_name']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Jabatan</label>
                            <input type="text" class="form-control" value="<?= esc($employee['position_name']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= old('phone', $employee['phone']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3"><?= old('address', $employee['address']) ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="/profile" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('photoInput').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('photoPreview');
            const placeholder = document.getElementById('photoPreviewPlaceholder');
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});
</script>
<?= $this->endSection() ?>
