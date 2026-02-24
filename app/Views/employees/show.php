<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-4">
        <div class="card text-center mb-3">
            <div class="card-body py-4">
                <?php if ($employee['photo']): ?>
                    <img src="/uploads/employees/<?= esc($employee['photo']) ?>"
                         style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:4px solid #eef2ff;margin-bottom:.75rem" alt="foto">
                <?php else: ?>
                    <div style="width:100px;height:100px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-weight:800;color:#4f7cff;font-size:2.5rem;margin:0 auto .75rem">
                        <?= strtoupper(substr($employee['name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <h5 class="fw-bold mb-1"><?= esc($employee['name']) ?></h5>
                <div class="text-muted mb-2" style="font-size:.875rem"><?= esc($employee['email']) ?></div>
                <span class="badge" style="background:#f3e8ff;color:#7c3aed;font-weight:600;font-size:.8rem">
                    <?= esc($employee['position_name']) ?>
                </span>
                <div class="mt-3 pt-3 border-top">
                    <span class="nip-badge"><?= esc($employee['nip']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-lines-fill me-2 text-primary"></i>Detail Profil Pegawai</span>
                <div class="d-flex gap-2">
                    <a href="/employees/edit/<?= $employee['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="/employees" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-0">
                    <?php
                    $fields = [
                        ['icon' => 'bi-person', 'label' => 'Nama Lengkap', 'value' => $employee['name']],
                        ['icon' => 'bi-envelope', 'label' => 'Email', 'value' => $employee['email']],
                        ['icon' => 'bi-card-text', 'label' => 'NIP', 'value' => $employee['nip'], 'mono' => true],
                        ['icon' => 'bi-gender-ambiguous', 'label' => 'Jenis Kelamin', 'value' => $employee['gender'] === 'L' ? 'Laki-laki' : 'Perempuan'],
                        ['icon' => 'bi-telephone', 'label' => 'Telepon', 'value' => $employee['phone'] ?: '-'],
                        ['icon' => 'bi-buildings', 'label' => 'Departemen', 'value' => $employee['department_name']],
                        ['icon' => 'bi-briefcase', 'label' => 'Jabatan', 'value' => $employee['position_name']],
                        ['icon' => 'bi-cash-stack', 'label' => 'Gaji', 'value' => 'Rp ' . number_format($employee['salary'], 0, ',', '.')],
                    ];
                    foreach ($fields as $f): ?>
                    <div class="col-12 py-2 border-bottom d-flex align-items-start">
                        <div class="text-muted me-3 mt-1" style="width:160px;font-size:.82rem;font-weight:600;flex-shrink:0">
                            <i class="bi <?= $f['icon'] ?> me-2"></i><?= $f['label'] ?>
                        </div>
                        <div style="font-weight:<?= isset($f['mono']) ? '400' : '500' ?>;font-family:<?= isset($f['mono']) ? 'DM Mono,monospace' : 'inherit' ?>">
                            <?= esc($f['value']) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if ($employee['address']): ?>
                    <div class="col-12 py-2 d-flex align-items-start">
                        <div class="text-muted me-3 mt-1" style="width:160px;font-size:.82rem;font-weight:600;flex-shrink:0">
                            <i class="bi bi-geo-alt me-2"></i>Alamat
                        </div>
                        <div style="font-weight:500"><?= nl2br(esc($employee['address'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
