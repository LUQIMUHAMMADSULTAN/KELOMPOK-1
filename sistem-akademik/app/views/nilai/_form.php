<?php
$nilai = $nilai ?? [];
$selectedKrs = $nilai['id_krs'] ?? '';
?>
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">KRS <span class="text-danger">*</span></label>
        <select name="id_krs" class="form-select" required>
            <option value="">-- Pilih KRS --</option>
            <?php foreach ($krs as $row): ?>
                <?php $hasGrade = !empty($row['id_nilai']) && (string) $row['id_krs'] !== (string) $selectedKrs; ?>
                <option value="<?= e($row['id_krs']) ?>" <?= $hasGrade ? 'disabled' : '' ?> <?= (string) $selectedKrs === (string) $row['id_krs'] ? 'selected' : '' ?>>
                    <?= e($row['id_krs']) ?> - <?= e($row['nim']) ?> / <?= e($row['nama_mahasiswa'] ?: '-') ?> - <?= e($row['nama_matkul'] ?: '-') ?> (Semester <?= e($row['semester']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label for="nilai_angka" class="form-label">Nilai Angka <span class="text-danger">*</span></label>
        <input
            type="number"
            id="nilai_angka"
            name="nilai_angka"
            class="form-control"
            min="0"
            max="100"
            step="1"
            value="<?= e($nilai['nilai_angka'] ?? '') ?>"
            data-thresholds="<?= e(json_encode(batas_nilai_huruf())) ?>"
            required
        >
    </div>
    <div class="col-md-6">
        <label class="form-label">Nilai Huruf Otomatis</label>
        <div class="form-control bg-light" aria-live="polite">
            <output id="nilai_huruf"><?= e($nilai['nilai_huruf'] ?? '-') ?></output>
        </div>
        <small class="text-muted">A: 80–100, B: 70–79, C: 60–69, D: 50–59, E: 0–49.</small>
    </div>
</div>
<script>
(() => {
    const input = document.getElementById('nilai_angka');
    const output = document.getElementById('nilai_huruf');
    const thresholds = JSON.parse(input.dataset.thresholds);
    const updateGrade = () => {
        if (input.value === '') {
            output.value = '-';
            return;
        }
        const score = Number(input.value);
        output.value = score < 0 || score > 100
            ? 'Nilai harus 0–100'
            : Object.entries(thresholds).find(([, minimum]) => score >= minimum)[0];
    };
    input.addEventListener('input', updateGrade);
    updateGrade();
})();
</script>
