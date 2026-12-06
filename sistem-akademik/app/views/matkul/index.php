<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold"><?= ($_SESSION['role'] ?? '') === 'dosen' ? 'Mata Kuliah yang Saya Ajar' : (($_SESSION['role'] ?? '') === 'mahasiswa' ? 'Jadwal & Mata Kuliah' : 'Data Mata Kuliah') ?></h3>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="<?= BASEURL ?>/matkul/create" class="btn btn-primary">Tambah Mata Kuliah</a>
    <?php endif; ?>
</div>
<?php if (($_SESSION['role'] ?? '') === 'mahasiswa'): ?>
    <div class="alert alert-info">
        Semester aktif: <strong><?= e($semesterAktif) ?></strong> |
        IPK: <strong><?= number_format((float) $ipk, 2) ?></strong> |
        SKS terambil: <strong><?= e($usedSks) ?>/<?= e($maxSks) ?></strong>.
        <?php if ($canTakeAdvanced): ?>IPK di atas 3, mata kuliah semester atas dengan ganjil/genap yang sama juga tersedia.<?php endif; ?>
    </div>
<?php endif; ?>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>#</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Jadwal</th><th>Semester</th><th>Dosen</th><?php if (in_array($_SESSION['role'] ?? '', ['admin', 'mahasiswa'], true)): ?><th class="text-center">Aksi</th><?php endif; ?></tr></thead>
        <tbody>
        <?php if (empty($matkul)): ?>
            <tr><td colspan="<?= in_array($_SESSION['role'] ?? '', ['admin', 'mahasiswa'], true) ? 8 : 7 ?>" class="text-center text-muted py-4">Belum ada data mata kuliah.</td></tr>
        <?php else: foreach ($matkul as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['kode_matkul']) ?></td>
                <td class="fw-semibold"><?= e($row['nama_matkul']) ?></td>
                <td><?= e($row['sks']) ?></td>
                <td><?= e($row['hari']) ?>, <?= e($row['jam_mulai'] ? substr($row['jam_mulai'], 0, 5) : '-') ?>–<?= e($row['jam_selesai'] ? substr($row['jam_selesai'], 0, 5) : '-') ?></td>
                <td><?= e($row['semester']) ?></td>
                <td><?= e($row['nama_dosen'] ?: '-') ?></td>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <td class="text-center">
                        <a href="<?= BASEURL ?>/matkul/edit/<?= rawurlencode($row['kode_matkul']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="<?= BASEURL ?>/matkul/delete/<?= rawurlencode($row['kode_matkul']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini?')">
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                <?php elseif (($_SESSION['role'] ?? '') === 'mahasiswa'): ?>
                    <td class="text-center">
                        <?php if ($row['id_krs']): ?>
                            <span class="badge bg-success">Sudah diambil</span>
                        <?php elseif ($usedSks + (int) $row['sks'] > $maxSks): ?>
                            <span class="badge bg-secondary">Batas SKS</span>
                        <?php else: ?>
                            <form action="<?= BASEURL ?>/krs/store" method="post" class="d-inline">
                                <input type="hidden" name="kode_matkul" value="<?= e($row['kode_matkul']) ?>">
                                <button type="submit" class="btn btn-sm btn-primary">Ambil Mata Kuliah</button>
                            </form>
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
