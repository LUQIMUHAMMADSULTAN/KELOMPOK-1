<?php $flash = take_flash(); ?>
<?php /* Form membuat akun dosen/mahasiswa dengan username NIM/NIDN; pesan flash ditampilkan aman memakai e(). */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center py-4" style="min-height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4 fw-bold">Buat Akun</h3>
                    <form action="<?= BASEURL ?>/auth/storeRegister" method="post">
                        <div class="mb-3">
                            <label class="form-label">Jenis Akun</label>
                            <select name="role" class="form-select" required>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="dosen">Dosen</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username (NIM / NIDN)</label>
                            <input type="text" name="username" class="form-control" maxlength="50" required autofocus>
                            <small class="text-muted">Username harus sama dengan NIM (mahasiswa) atau NIDN (dosen) yang sudah didaftarkan admin.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" minlength="6" required>
                            <small class="text-muted">Minimal 6 karakter.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirm" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Buat Akun</button>
                    </form>
                    <div class="text-center mt-3 small">
                        Sudah punya akun? <a href="<?= BASEURL ?>/auth/login">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>