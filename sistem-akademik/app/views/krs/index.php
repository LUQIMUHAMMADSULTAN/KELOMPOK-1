<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><?= ($_SESSION['role'] ?? '') === 'mahasiswa' ? 'KRS dan Jadwal Saya' : 'Data KRS' ?></h3>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="<?= BASEURL ?>/krs/create" class="btn btn-primary">Tambah KRS</a>
    <?php elseif (($_SESSION['role'] ?? '') === 'mahasiswa'): ?>
        <a href="<?= BASEURL ?>/matkul" class="btn btn-primary">Ambil Mata Kuliah</a>
    <?php endif; ?>
</div>
<?php if (($_SESSION['role'] ?? '') === 'mahasiswa'): ?>
    <div class="alert alert-info">
        Semester aktif: <strong><?= e($semesterAktif) ?></strong> |
        SKS terambil: <strong><?= e($usedSks) ?>/<?= e($maxSks) ?></strong>.
        Batas menjadi 24 SKS jika IPK di atas 3.
    </div>
<?php endif; ?>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>#</th><?php if (($_SESSION['role'] ?? '') === 'admin'): ?><th>NIM</th><th>Nama Mahasiswa</th><?php endif; ?><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Hari</th><th>Jam</th><th>Semester Matkul</th><th>Semester KRS</th><?php if (($_SESSION['role'] ?? '') === 'mahasiswa'): ?><th>Dosen</th><th>Nilai</th><?php else: ?><th class="text-center">Aksi</th><?php endif; ?></tr></thead>
        <tbody>
        <?php if (empty($krs)): ?>
            <tr><td colspan="<?= ($_SESSION['role'] ?? '') === 'admin' ? 11 : 10 ?>" class="text-center text-muted py-4">Belum ada data KRS.</td></tr>
        <?php else: foreach ($krs as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><td><?= e($row['nim']) ?></td><td><?= e($row['nama_mahasiswa'] ?: '-') ?></td><?php endif; ?>
                <td><?= e($row['kode_matkul']) ?></td>
                <td><?= e($row['nama_matkul'] ?: '-') ?></td>
                <td><?= e($row['sks'] ?? '-') ?></td>
                <td><?= e($row['hari'] ?? '-') ?></td>
                <td><?= e($row['jam_mulai'] ? substr($row['jam_mulai'], 0, 5) : '-') ?>–<?= e($row['jam_selesai'] ? substr($row['jam_selesai'], 0, 5) : '-') ?></td>
                <td><?= e($row['semester_matkul'] ?? '-') ?></td>
                <td><?= e($row['semester']) ?></td>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <td class="text-center">
                    <a href="<?= BASEURL ?>/krs/edit/<?= e($row['id_krs']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                    <form action="<?= BASEURL ?>/krs/delete/<?= e($row['id_krs']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data KRS ini?')">
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
                <?php else: ?>
                <td><?= e($row['nama_dosen'] ?: '-') ?></td>
                <td><?= $row['nilai_huruf'] ? e($row['nilai_huruf']) . ' (' . e($row['nilai_angka']) . ')' : 'Belum ada nilai' ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
