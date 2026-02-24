<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Search & Filter Bar -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" action="/employees" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label mb-1" style="font-size:.8rem;font-weight:600">Cari Pegawai</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Nama atau NIP..."
                           value="<?= esc($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label mb-1" style="font-size:.8rem;font-weight:600">Filter Departemen</label>
                <select name="department_id" class="form-select">
                    <option value="0">Semua Departemen</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $departmentId == $dept['id'] ? 'selected' : '' ?>>
                            <?= esc($dept['department_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="/employees" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-people me-2 text-primary"></i>
            Data Pegawai
            <span class="badge bg-primary ms-1"><?= count($employees) ?></span>
        </span>
        <a href="/employees/create" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Tambah Pegawai
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>NIP</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Gaji</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-2 d-block mb-2"></i>
                        Tidak ada data pegawai ditemukan
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($employees as $emp): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($emp['photo']): ?>
                                <img src="/uploads/employees/<?= esc($emp['photo']) ?>" class="employee-avatar" alt="foto">
                            <?php else: ?>
                                <div style="width:40px;height:40px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-weight:700;color:#4f7cff;font-size:.9rem;flex-shrink:0">
                                    <?= strtoupper(substr($emp['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:600"><?= esc($emp['name']) ?></div>
                                <div class="text-muted" style="font-size:.78rem"><?= esc($emp['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="nip-badge"><?= esc($emp['nip']) ?></span></td>
                    <td><?= esc($emp['department_name']) ?></td>
                    <td>
                        <span class="badge" style="background:#f3e8ff;color:#7c3aed;font-weight:600">
                            <?= esc($emp['position_name']) ?>
                        </span>
                    </td>
                    <td style="font-weight:600">
                        Rp <?= number_format($emp['salary'], 0, ',', '.') ?>
                    </td>
                    <td class="text-center">
                        <a href="/employees/<?= $emp['id'] ?>" class="btn btn-outline-secondary btn-sm" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="/employees/edit/<?= $emp['id'] ?>" class="btn btn-outline-primary btn-sm" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="/employees/delete/<?= $emp['id'] ?>" class="btn btn-outline-danger btn-sm" title="Hapus"
                           onclick="return confirm('Yakin ingin menghapus pegawai ini? Data user juga akan terhapus.')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
