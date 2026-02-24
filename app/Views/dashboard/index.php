<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-value"><?= $totalEmployees ?></div>
                <div class="stat-label">Total Pegawai</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-diagram-3-fill"></i></div>
            <div>
                <div class="stat-value"><?= $totalDepartments ?></div>
                <div class="stat-label">Departemen</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-briefcase-fill"></i></div>
            <div>
                <div class="stat-value"><?= $totalPositions ?></div>
                <div class="stat-label">Jabatan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-calendar-check-fill"></i></div>
            <div>
                <div class="stat-value"><?= date('Y') ?></div>
                <div class="stat-label">Tahun Berjalan</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2 text-primary"></i>Data Pegawai</span>
        <?php if (session()->get('role') === 'admin'): ?>
            <a href="/employees/create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pegawai
            </a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>NIP</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Gender</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentEmployees)): ?>
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada data pegawai
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach (array_slice($recentEmployees, 0, 10) as $emp): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($emp['photo']): ?>
                                <img src="/uploads/employees/<?= esc($emp['photo']) ?>" class="employee-avatar" alt="foto">
                            <?php else: ?>
                                <div style="width:40px;height:40px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-weight:700;color:#4f7cff;font-size:.9rem">
                                    <?= strtoupper(substr($emp['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="fw-600" style="font-weight:600"><?= esc($emp['name']) ?></div>
                                <div class="text-muted" style="font-size:.78rem"><?= esc($emp['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="nip-badge"><?= esc($emp['nip']) ?></span></td>
                    <td><?= esc($emp['department_name']) ?></td>
                    <td><?= esc($emp['position_name']) ?></td>
                    <td>
                        <span class="badge <?= $emp['gender'] === 'L' ? 'bg-primary' : 'bg-pink' ?>"
                              style="<?= $emp['gender'] === 'P' ? 'background:#f472b6' : '' ?>">
                            <?= $emp['gender'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
