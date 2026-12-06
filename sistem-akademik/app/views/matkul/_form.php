<?php
$matkul = $matkul ?? [];
$selectedDosen = $matkul['nidn'] ?? '';
?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
        <input type="text" name="kode_matkul" class="form-control" value="<?= e($matkul['kode_matkul'] ?? '') ?>" required <?= isset($matkul['kode_matkul']) ? 'readonly' : '' ?>>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
        <input type="text" name="nama_matkul" class="form-control" value="<?= e($matkul['nama_matkul'] ?? '') ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">SKS <span class="text-danger">*</span></label>
        <input type="number" name="sks" class="form-control" min="1" max="9" value="<?= e($matkul['sks'] ?? '') ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Hari <span class="text-danger">*</span></label>
        <input type="text" name="hari" class="form-control" value="<?= e($matkul['hari'] ?? '') ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
        <input type="time" name="jam_mulai" class="form-control" value="<?= e($matkul['jam_mulai'] ?? '') ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
        <input type="time" name="jam_selesai" class="form-control" value="<?= e($matkul['jam_selesai'] ?? '') ?>" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Semester <span class="text-danger">*</span></label>
        <input type="number" name="semester" class="form-control" min="1" value="<?= e($matkul['semester'] ?? 1) ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Dosen</label>
        <select name="nidn" class="form-select">
            <option value="">-- Pilih Dosen --</option>
            <?php foreach ($dosen as $row): ?>
                <option value="<?= e($row['nidn']) ?>" <?= $selectedDosen === $row['nidn'] ? 'selected' : '' ?>>
                    <?= e($row['nidn']) ?> - <?= e($row['nama_dosen']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
