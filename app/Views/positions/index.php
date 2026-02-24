<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-briefcase me-2 text-primary"></i>Daftar Jabatan</span>
        <a href="/positions/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Nama Jabatan</th>
                    <th>Dibuat</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($positions)): ?>
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada jabatan
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($positions as $i => $pos): ?>
                <tr>
                    <td class="text-muted"><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:8px;background:#fff7ed;display:flex;align-items:center;justify-content:center;color:#ea580c">
                                <i class="bi bi-briefcase-fill"></i>
                            </div>
                            <span style="font-weight:600"><?= esc($pos['position_name']) ?></span>
                        </div>
                    </td>
                    <td class="text-muted" style="font-size:.82rem"><?= date('d M Y', strtotime($pos['created_at'])) ?></td>
                    <td class="text-center">
                        <a href="/positions/edit/<?= $pos['id'] ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="/positions/delete/<?= $pos['id'] ?>" class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Hapus jabatan ini?')">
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
