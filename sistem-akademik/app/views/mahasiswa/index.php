<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php /* $mahasiswa berisi daftar dari controller admin; e() mengamankan nilai kolom sebelum masuk ke HTML. */ ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Data Mahasiswa</h3>
    <a href="<?= BASEURL ?>/mahasiswa/create" class="btn btn-primary">Tambah Mahasiswa</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>#</th><th>NIM</th><th>Nama Mahasiswa</th><th>Semester Aktif</th><th>Alamat</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        <?php if (empty($mahasiswa)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
        <?php else: foreach ($mahasiswa as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['nim']) ?></td>
                <td class="fw-semibold"><?= e($row['nama_mahasiswa']) ?></td>
                <td><?= e($row['semester_aktif']) ?></td>
                <td class="text-muted"><?= !empty($row['alamat']) ? e(mb_strimwidth($row['alamat'], 0, 45, '...')) : '-' ?></td>
                <td class="text-center">
                    <a href="<?= BASEURL ?>/mahasiswa/edit/<?= rawurlencode($row['nim']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                    <form action="<?= BASEURL ?>/mahasiswa/delete/<?= rawurlencode($row['nim']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>