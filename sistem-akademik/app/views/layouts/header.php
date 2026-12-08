<?php $flash = take_flash(); ?>
<?php /* Menu dibatasi berdasarkan role session; e() mengamankan judul, identitas, dan pesan flash. */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? e($title) . ' - ' : '' ?><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar Utama -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASEURL ?>"><?= APP_NAME ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>">Dashboard</a></li>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/dosen">Data Dosen</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/mahasiswa">Data Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/users">Akun</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/matkul">Mata Kuliah</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/krs">KRS</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/nilai">Nilai</a></li>
                <?php elseif (($_SESSION['role'] ?? '') === 'dosen'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/matkul">Mata Kuliah Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/nilai">Input Nilai</a></li>
                <?php elseif (($_SESSION['role'] ?? '') === 'mahasiswa'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/matkul">Jadwal & Mata Kuliah</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/krs">KRS Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASEURL ?>/nilai">Nilai Saya</a></li>
                <?php endif; ?>
            </ul>
            <!-- Bagian Kanan Navbar (Username & Tombol Logout) -->
            <ul class="navbar-nav align-items-center">
                <?php if (in_array($_SESSION['role'] ?? '', ['dosen', 'mahasiswa'], true)): ?>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Halo, <?= e($_SESSION['full_name'] ?? $_SESSION['username']) ?>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="<?= BASEURL ?>/profil">Profil Saya</a></li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <form action="<?= BASEURL ?>/auth/logout" method="post">
                <button type="submit" class="dropdown-item">Logout</button>
            </form>
        </li>
    </ul>
</li>
<?php else: ?>
<li class="nav-item me-3">
    <span class="nav-link text-warning mb-0">Halo, <?= e($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin') ?></span>
</li>
<li class="nav-item">
    <form action="<?= BASEURL ?>/auth/logout" method="post" class="d-inline">
        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
    </form>
</li>
<?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-2">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>