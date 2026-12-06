<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Edit Akun</h3>
    <a href="<?= BASEURL ?>/users" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="<?= BASEURL ?>/users/update" method="post">
        <input type="hidden" name="id" value="<?= e($user['id']) ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" value="<?= e($user['full_name']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Role</label>
                <input type="text" class="form-control" value="<?= e(ucfirst($user['role'])) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" maxlength="50" value="<?= e($user['username']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirm" class="form-control" minlength="6" autocomplete="new-password">
            </div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
    </form>
</div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
