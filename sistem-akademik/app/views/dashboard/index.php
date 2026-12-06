<?php require ROOT_PATH . '/app/views/layouts/header.php'; ?>
<div class="mb-4">
    <h3 class="fw-bold">Dashboard Akademik</h3>
    <p class="text-muted">Selamat datang, <strong><?= e($_SESSION['full_name'] ?? $_SESSION['username']) ?></strong>.</p>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title text-uppercase small opacity-75">Dosen</h6>
                <h2 class="fw-bold mb-0"><?= $totalDosen ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <h6 class="card-title text-uppercase small opacity-75">Mahasiswa</h6>
                <h2 class="fw-bold mb-0"><?= $totalMahasiswa ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-info text-dark">
            <div class="card-body">
                <h6 class="card-title text-uppercase small opacity-75">Mata Kuliah</h6>
                <h2 class="fw-bold mb-0"><?= $totalMatkul ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title text-uppercase small opacity-75">KRS</h6>
                <h2 class="fw-bold mb-0"><?= $totalKrs ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-secondary text-white">
            <div class="card-body">
                <h6 class="card-title text-uppercase small opacity-75">Nilai</h6>
                <h2 class="fw-bold mb-0"><?= $totalNilai ?></h2>
            </div>
        </div>
    </div>
</div>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>
