<?php $mahasiswa = $mahasiswa ?? []; ?>
<?php /* $mahasiswa berisi data saat edit atau kosong saat tambah; e() menjaga nilai form tetap aman. */ ?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">NIM <span class="text-danger">*</span></label>
        <input type="text" name="nim" class="form-control" value="<?= e($mahasiswa['nim'] ?? '') ?>" required <?= isset($mahasiswa['nim']) ? 'readonly' : '' ?>>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
        <input type="text" name="nama_mahasiswa" class="form-control" value="<?= e($mahasiswa['nama_mahasiswa'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Semester Aktif <span class="text-danger">*</span></label>
        <input type="number" name="semester_aktif" class="form-control" min="1" max="255" value="<?= e($mahasiswa['semester_aktif'] ?? 1) ?>" required>
        <small class="text-muted">Dikelola admin; mahasiswa tidak dapat mengubah semester aktifnya.</small>
    </div>
    <div class="col-12">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2"><?= e($mahasiswa['alamat'] ?? '') ?></textarea>
</div>
</div>
