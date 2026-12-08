<?php
// Profil dan foto dikirim controller; role dari session menentukan label serta data yang ditampilkan.
$isDosen = ($_SESSION['role'] ?? '') === 'dosen';
$nama = $isDosen ? $profil['nama_dosen'] : $profil['nama_mahasiswa'];
require ROOT_PATH . '/app/views/layouts/header.php';
?>
<div class="mb-4">
    <h3 class="fw-bold mb-0">Profil Saya</h3>
    <small class="text-muted"><?= $isDosen ? 'Dosen' : 'Mahasiswa' ?></small>
</div>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
    <div class="row g-4">
        <div class="col-md-3 text-center">
            <?php if (!empty($foto)): ?>
                <img src="<?= e(BASEURL . '/' . $foto) ?>" alt="Foto profil"
                     class="rounded-circle border mb-3" style="width:150px;height:150px;object-fit:cover;">
            <?php else: ?>
                <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:150px;height:150px;font-size:3.5rem;">
                    <?= e(mb_strtoupper(mb_substr($nama, 0, 1))) ?>
                </div>
            <?php endif; ?>

            <form action="<?= BASEURL ?>/profil/uploadFoto" method="post" enctype="multipart/form-data">
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="form-control form-control-sm mb-2" required>
                <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Foto</button>
                <small class="text-muted d-block mt-1">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </form>

            <?php if (!empty($foto)): ?>
            <form action="<?= BASEURL ?>/profil/hapusFoto" method="post" class="mt-2"
                  onsubmit="return confirm('Hapus foto profil?')">
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">Hapus Foto</button>
            </form>
            <?php endif; ?>
        </div>

        <div class="col-md-9">
            <table class="table table-borderless mb-0">
                <tr>
                    <th style="width:200px;">Nama</th>
                    <td><?= e($nama) ?></td>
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
        </div>
    </div>
</div></div>

<?php /* Daftar mata kuliah hanya relevan bagi dosen; nilai dinamis ditampilkan melalui e(). */ ?>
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