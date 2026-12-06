<?php
$profiles = $profiles ?? [];
$role = $role ?? '';
$profileLabel = $role === 'dosen' ? 'NIDN' : 'NIM';
require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Buat Akun <?= e(ucfirst($role)) ?></h3>
    <a href="<?= BASEURL ?>/users" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <?php if (empty($profiles)): ?>
        <div class="alert alert-info">
            Tidak ada profil <?= e($role) ?> yang bisa dibuatkan akun. Tambahkan data profil terlebih dahulu atau pastikan profil tersebut belum memiliki akun.
        </div>
    <?php endif; ?>
    <form action="<?= BASEURL ?>/users/store" method="post">
        <input type="hidden" name="role" value="<?= e($role) ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Profil <?= e(ucfirst($role)) ?> (<?= e($profileLabel) ?>) <span class="text-danger">*</span></label>
                <select name="profile_id" class="form-select" required <?= empty($profiles) ? 'disabled' : '' ?>>
                    <option value="">-- Pilih Profil --</option>
                    <?php foreach ($profiles as $profile): ?>
                        <option value="<?= e($profile['identifier']) ?>">
                            <?= e($profile['identifier']) ?> - <?= e($profile['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" maxlength="50" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" minlength="6" required>
                <small class="text-muted">Minimal 6 karakter.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirm" class="form-control" minlength="6" required>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" <?= empty($profiles) ? 'disabled' : '' ?>>Buat Akun</button>
        </div>
    </form>
</div></div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
