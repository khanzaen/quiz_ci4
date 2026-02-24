<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php if (!$employee): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Data profil pegawai belum tersedia. Silakan hubungi administrator.
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya</span>
                <a href="/profile/edit" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit Profil
                </a>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-4 mb-4 pb-4 border-bottom">
                    <?php if ($employee['photo']): ?>
                        <img src="/uploads/employees/<?= esc($employee['photo']) ?>"
                             style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:4px solid #eef2ff" alt="foto">
                    <?php else: ?>
                        <div style="width:90px;height:90px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-weight:800;color:#4f7cff;font-size:2rem;flex-shrink:0">
                            <?= strtoupper(substr($employee['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h4 class="fw-bold mb-1"><?= esc($employee['name']) ?></h4>
                        <div class="text-muted mb-2"><?= esc($employee['email']) ?></div>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge" style="background:#f3e8ff;color:#7c3aed"><?= esc($employee['position_name']) ?></span>
                            <span class="badge" style="background:#ecfdf5;color:#065f46"><?= esc($employee['department_name']) ?></span>
                            <span class="nip-badge"><?= esc($employee['nip']) ?></span>
                        </div>
                    </div>
                </div>

                <div class="row g-0">
                    <?php
                    $fields = [
                        ['icon' => 'bi-gender-ambiguous', 'label' => 'Jenis Kelamin', 'value' => $employee['gender'] === 'L' ? 'Laki-laki' : 'Perempuan'],
                        ['icon' => 'bi-telephone', 'label' => 'No. Telepon', 'value' => $employee['phone'] ?: '-'],
                        ['icon' => 'bi-cash-stack', 'label' => 'Gaji', 'value' => 'Rp ' . number_format($employee['salary'], 0, ',', '.')],
                        ['icon' => 'bi-calendar3', 'label' => 'Bergabung', 'value' => date('d F Y', strtotime($employee['created_at']))],
                    ];
                    foreach ($fields as $f): ?>
                    <div class="col-sm-6 py-2">
                        <div class="text-muted" style="font-size:.78rem;font-weight:600">
                            <i class="bi <?= $f['icon'] ?> me-1"></i><?= $f['label'] ?>
                        </div>
                        <div style="font-weight:600;margin-top:2px"><?= esc($f['value']) ?></div>
                    </div>
                    <?php endforeach; ?>
                    <?php if ($employee['address']): ?>
                    <div class="col-12 pt-2 mt-1 border-top">
                        <div class="text-muted" style="font-size:.78rem;font-weight:600">
                            <i class="bi bi-geo-alt me-1"></i>Alamat
                        </div>
                        <div style="font-weight:600;margin-top:2px"><?= nl2br(esc($employee['address'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
