<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php /* $dosen berisi daftar dari controller admin; e() mengamankan nilai kolom sebelum masuk ke HTML. */ ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Data Dosen</h3>
    <a href="<?= BASEURL ?>/dosen/create" class="btn btn-primary">Tambah Dosen</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>#</th><th>NIDN</th><th>Nama Dosen</th><th>Alamat</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
        <?php if (empty($dosen)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data dosen.</td></tr>
        <?php else: foreach ($dosen as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['nidn']) ?></td>
                <td class="fw-semibold"><?= e($row['nama_dosen']) ?></td>
                <td class="text-muted"><?= !empty($row['alamat']) ? e(mb_strimwidth($row['alamat'], 0, 45, '...')) : '-' ?></td>
                <td class="text-center">
                    <a href="<?= BASEURL ?>/dosen/edit/<?= rawurlencode($row['nidn']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                    <form action="<?= BASEURL ?>/dosen/delete/<?= rawurlencode($row['nidn']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data dosen ini?')">
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>