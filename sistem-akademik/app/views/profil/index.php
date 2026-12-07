<?php
$isDosen = ($_SESSION['role'] ?? '') === 'dosen';
require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="mb-4">
    <h3 class="fw-bold mb-0">Profil Saya</h3>
    <small class="text-muted"><?= $isDosen ? 'Dosen' : 'Mahasiswa' ?></small>
</div>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
    <table class="table table-borderless mb-0">
        <tr>
            <th style="width:200px;">Nama</th>
            <td><?= e($isDosen ? $profil['nama_dosen'] : $profil['nama_mahasiswa']) ?></td>
        </tr>
        <tr>
            <th><?= $isDosen ? 'NIDN' : 'NIM' ?></th>
            <td><?= e($isDosen ? $profil['nidn'] : $profil['nim']) ?></td>
        </tr>
        <?php if (!$isDosen): ?>
        <tr>
            <th>Semester Aktif</th>
            <td><?= e($profil['semester_aktif']) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <th>Alamat</th>
            <td><?= !empty($profil['alamat']) ? nl2br(e($profil['alamat'])) : '<span class="text-muted">Belum diisi. Hubungi admin.</span>' ?></td>
        </tr>
    </table>
</div></div>

<?php if ($isDosen): ?>
<div class="card border-0 shadow-sm"><div class="card-body">
    <h5 class="fw-bold mb-3">Mata Kuliah yang Diampu</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Kode</th><th>Mata Kuliah</th><th class="text-center">SKS</th><th>Jadwal</th><th class="text-center">Semester</th></tr>
            </thead>
            <tbody>
            <?php if (empty($matkul)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada mata kuliah yang diampu.</td></tr>
            <?php else: foreach ($matkul as $row): ?>
                <tr>
                    <td><?= e($row['kode_matkul']) ?></td>
                    <td><?= e($row['nama_matkul']) ?></td>
                    <td class="text-center"><?= e($row['sks']) ?></td>
                    <td><?= e($row['hari']) ?>, <?= e(substr((string) $row['jam_mulai'], 0, 5)) ?> - <?= e(substr((string) $row['jam_selesai'], 0, 5)) ?></td>
                    <td class="text-center"><?= e($row['semester']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div></div>
<?php endif; ?>
<?php require ROOT_PATH . '/app/views/layouts/footer.php'; ?>