<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-diagram-3 me-2 text-primary"></i>Daftar Departemen</span>
        <a href="/departments/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Nama Departemen</th>
                    <th>Dibuat</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($departments)): ?>
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada departemen
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($departments as $i => $dept): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:8px;background:#eef2ff;display:flex;align-items:center;justify-content:center;color:#4f7cff">
                                <i class="bi bi-building"></i>
                            </div>
                            <span style="font-weight:600"><?= esc($dept['department_name']) ?></span>
                        </div>
                    </td>
                    <td class="text-muted" style="font-size:.82rem"><?= date('d M Y', strtotime($dept['created_at'])) ?></td>
                    <td class="text-center">
                        <a href="/departments/edit/<?= $dept['id'] ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="/departments/delete/<?= $dept['id'] ?>" class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Hapus departemen ini?')">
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
