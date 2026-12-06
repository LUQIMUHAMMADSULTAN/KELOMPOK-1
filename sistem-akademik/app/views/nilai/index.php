<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><?= ($_SESSION['role'] ?? '') === 'mahasiswa' ? 'Nilai Saya' : (($_SESSION['role'] ?? '') === 'dosen' ? 'Nilai Mata Kuliah Saya' : 'Data Nilai') ?></h3>
    <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'dosen'], true)): ?>
        <a href="<?= BASEURL ?>/nilai/create" class="btn btn-primary">Input Nilai</a>
    <?php endif; ?>
</div>
<?php if (($_SESSION['role'] ?? '') === 'mahasiswa' && $summary !== null): ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-uppercase small opacity-75">IPK</h6>
                    <h2 class="fw-bold mb-0"><?= number_format($summary['ipk'], 2) ?></h2>
                </div>
            </div>
        </div>
        <?php foreach ($summary['ips'] as $semester => $ips): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="text-uppercase small text-muted">IPS Semester <?= e($semester) ?></h6>
                        <h2 class="fw-bold mb-0"><?= number_format($ips, 2) ?></h2>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="text-muted small">IPS/IPK dihitung dari nilai berbobot SKS: A=4, B=3, C=2, D=1, E=0.</p>
<?php endif; ?>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>#</th><?php if (($_SESSION['role'] ?? '') !== 'mahasiswa'): ?><th>NIM</th><?php endif; ?><th>Nama Mahasiswa</th><th>Mata Kuliah</th><th>Semester</th><th>Nilai Angka</th><th>Nilai Huruf</th><?php if (in_array($_SESSION['role'] ?? '', ['admin', 'dosen'], true)): ?><th class="text-center">Aksi</th><?php endif; ?></tr></thead>
        <tbody>
        <?php if (empty($nilai)): ?>
            <tr><td colspan="<?= ($_SESSION['role'] ?? '') === 'mahasiswa' ? 6 : (($_SESSION['role'] ?? '') === 'dosen' ? 8 : 8) ?>" class="text-center text-muted py-4">Belum ada data nilai.</td></tr>
        <?php else: foreach ($nilai as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <?php if (($_SESSION['role'] ?? '') !== 'mahasiswa'): ?><td><?= e($row['nim'] ?: '-') ?></td><?php endif; ?>
                <td><?= e($row['nama_mahasiswa'] ?: '-') ?></td>
                <td><?= e($row['nama_matkul'] ?: '-') ?></td>
                <td><?= e($row['semester'] ?? '-') ?></td>
                <td><?= e($row['nilai_angka']) ?></td>
                <td><?= e($row['nilai_huruf']) ?></td>
                <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'dosen'], true)): ?><td class="text-center">
                    <a href="<?= BASEURL ?>/nilai/edit/<?= e($row['id_nilai']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                    <form action="<?= BASEURL ?>/nilai/delete/<?= e($row['id_nilai']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data nilai ini?')">
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
