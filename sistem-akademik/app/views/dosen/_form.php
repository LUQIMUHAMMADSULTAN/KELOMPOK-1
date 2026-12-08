<?php $dosen = $dosen ?? []; ?>
<?php /* $dosen berisi data saat edit atau kosong saat tambah; e() mencegah nilai form menjadi HTML aktif. */ ?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">NIDN <span class="text-danger">*</span></label>
        <input type="text" name="nidn" class="form-control" value="<?= e($dosen['nidn'] ?? '') ?>" required <?= isset($dosen['nidn']) ? 'readonly' : '' ?>>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Dosen <span class="text-danger">*</span></label>
        <input type="text" name="nama_dosen" class="form-control" value="<?= e($dosen['nama_dosen'] ?? '') ?>" required>
    </div>
    <div class="col-12">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2"><?= e($dosen['alamat'] ?? '') ?></textarea>
</div>
</div>
