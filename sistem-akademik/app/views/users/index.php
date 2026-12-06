<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Pengelolaan Akun</h3>
    <div class="d-flex gap-2">
        <a href="<?= BASEURL ?>/users/create/dosen" class="btn btn-outline-primary">Buat Akun Dosen</a>
        <a href="<?= BASEURL ?>/users/create/mahasiswa" class="btn btn-primary">Buat Akun Mahasiswa</a>
    </div>
</div>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Username</th><th>Nama</th><th>Role</th><th>NIDN/NIM</th><th class="text-center">Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada akun.</td></tr>
        <?php else: foreach ($users as $i => $row): ?>
            <?php
            $profileId = $row['role'] === 'dosen'
                ? ($row['nidn'] ?? '-')
                : ($row['role'] === 'mahasiswa' ? ($row['nim'] ?? '-') : '-');
            $name = $row['full_name'] ?: ($row['nama_dosen'] ?: ($row['nama_mahasiswa'] ?: '-'));
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['username']) ?></td>
                <td class="fw-semibold"><?= e($name) ?></td>
                <td><?= e(ucfirst($row['role'])) ?></td>
                <td><?= e($profileId) ?></td>
                <td class="text-center">
                    <a href="<?= BASEURL ?>/users/edit/<?= e($row['id']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                    <?php if ((int) $row['id'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                    <form action="<?= BASEURL ?>/users/delete/<?= e($row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus akun ini?')">
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
