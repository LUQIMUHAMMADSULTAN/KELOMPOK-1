<?php
$krs = $krs ?? [];
$selectedNim = $krs['nim'] ?? '';
$selectedMatkul = $krs['kode_matkul'] ?? '';
$isStudent = $isStudent ?? false;
?>
<div class="row g-3">
    <?php if (!$isStudent): ?>
    <div class="col-md-6">
        <label class="form-label">Mahasiswa <span class="text-danger">*</span></label>
        <select name="nim" class="form-select" required>
            <option value="">-- Pilih Mahasiswa --</option>
            <?php foreach ($mahasiswa as $row): ?>
                <option value="<?= e($row['nim']) ?>" <?= $selectedNim === $row['nim'] ? 'selected' : '' ?>>
                    <?= e($row['nim']) ?> - <?= e($row['nama_mahasiswa']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php else: ?>
    <div class="col-12">
        <p class="mb-0">Mahasiswa: <strong><?= e($_SESSION['full_name'] ?? $_SESSION['nim']) ?></strong> — Semester aktif <?= e($semesterAktif) ?>.</p>
    </div>
    <?php endif; ?>
    <div class="col-md-6">
        <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
        <select name="kode_matkul" class="form-select" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <?php foreach ($matkul as $row): ?>
                <?php if ($isStudent && !empty($row['id_krs'])) continue; ?>
                <?php if ($isStudent && $usedSks + (int) $row['sks'] > $maxSks) continue; ?>
                <option value="<?= e($row['kode_matkul']) ?>" <?= $selectedMatkul === $row['kode_matkul'] ? 'selected' : '' ?>>
                    <?= e($row['kode_matkul']) ?> - <?= e($row['nama_matkul']) ?> (Semester <?= e($row['semester']) ?>, <?= e($row['sks']) ?> SKS, <?= e($row['hari']) ?> <?= e($row['jam_mulai'] ? substr($row['jam_mulai'], 0, 5) : '-') ?>–<?= e($row['jam_selesai'] ? substr($row['jam_selesai'], 0, 5) : '-') ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if (!$isStudent): ?>
    <div class="col-md-4">
        <label class="form-label">Semester <span class="text-danger">*</span></label>
        <input type="number" name="semester" class="form-control" min="1" value="<?= e($krs['semester'] ?? '') ?>" required>
    </div>
    <?php else: ?>
    <div class="col-12"><small class="text-muted">Semester KRS mengikuti semester aktif Anda. Batas pengambilan: <?= e($usedSks) ?>/<?= e($maxSks) ?> SKS.</small></div>
    <?php endif; ?>
</div>
