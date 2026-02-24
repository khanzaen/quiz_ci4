<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-plus me-2 text-primary"></i>Tambah Pegawai Baru</div>
            <div class="card-body p-4">
                <form action="/employees/store" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <h6 class="fw-bold text-muted mb-3 pb-2 border-bottom">
                        <i class="bi bi-person me-2"></i>Akun & Informasi Pribadi
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIP <span class="text-danger">*</span></label>
                            <input type="text" name="nip" class="form-control" value="<?= old('nip') ?>"
                                   placeholder="cth: EMP001" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option value="L" <?= old('gender') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="P" <?= old('gender') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="2"
                                      placeholder="Alamat lengkap..."><?= old('address') ?></textarea>
                        </div>
                    </div>

                    <h6 class="fw-bold text-muted mb-3 pb-2 border-bottom">
                        <i class="bi bi-buildings me-2"></i>Informasi Pekerjaan
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Departemen <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select" required>
                                <option value="">Pilih Departemen...</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>" <?= old('department_id') == $dept['id'] ? 'selected' : '' ?>>
                                        <?= esc($dept['department_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <select name="position_id" class="form-select" required>
                                <option value="">Pilih Jabatan...</option>
                                <?php foreach ($positions as $pos): ?>
                                    <option value="<?= $pos['id'] ?>" <?= old('position_id') == $pos['id'] ? 'selected' : '' ?>>
                                        <?= esc($pos['position_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gaji (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="salary" class="form-control" value="<?= old('salary') ?>"
                                   min="0" step="100000" placeholder="5000000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Pegawai</label>
                            <input type="file" name="photo" id="photoInput" class="form-control" accept="image/*">
                            <div class="form-text">Format: JPG/PNG. Maks. 2MB</div>
                        </div>
                        <div class="col-12" id="photoPreviewWrap" style="display:none">
                            <img id="photoPreview" class="photo-preview" src="" alt="Preview">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-person-plus me-1"></i>Tambah Pegawai
                        </button>
                        <a href="/employees" class="btn btn-outline-secondary">Batal</a>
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
            document.getElementById('photoPreview').src = e.target.result;
            document.getElementById('photoPreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>
<?= $this->endSection() ?>
