<?php
class Upload {
    // Batasi ukuran foto untuk menjaga unggahan tetap ringan dan mengurangi beban penyimpanan.
    const MAX_BYTES = 2097152; // 2 MB
    const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    // Simpan foto yang sudah divalidasi, kembalikan path relatif (mis. uploads/profil/abc.jpg).
    public static function foto(array $file, string $subdir = 'profil'): string {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Pilih foto terlebih dahulu.');
        }
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException('Ukuran foto melebihi batas 2 MB.');
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Foto gagal diunggah (kode ' . (int) $error . ').');
        }
        // Periksa batas ukuran sebelum memproses dan menyimpan gambar.
        if (($file['size'] ?? 0) > self::MAX_BYTES) {
            throw new RuntimeException('Ukuran foto melebihi batas 2 MB.');
        }
        if (!is_uploaded_file($file['tmp_name'] ?? '')) {
            throw new RuntimeException('Berkas tidak valid.');
        }
        if (!class_exists('finfo')) {
            throw new RuntimeException('Ekstensi fileinfo belum aktif di server.');
        }

        // Tipe berkas dibaca dari ISI berkas, bukan dari nama atau $_FILES['type'].
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($file['tmp_name']);
        if (!isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
        }
        if (@getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Berkas bukan gambar yang sah.');
        }

        // Nama acak: nama asli dari pengguna tidak pernah dipakai.
        $nama = bin2hex(random_bytes(16)) . '.' . self::ALLOWED[$mime];
        $dir = ROOT_PATH . '/public/uploads/' . trim($subdir, '/');
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('Folder unggahan tidak dapat dibuat.');
        }
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $nama)) {
            throw new RuntimeException('Gagal menyimpan foto.');
        }
        return 'uploads/' . trim($subdir, '/') . '/' . $nama;
    }

    // Hapus file hanya jika benar-benar berada di dalam public/uploads.
    public static function hapus(?string $relative): void {
        if (!$relative) {
            return;
        }
        // Resolusi path mencegah penghapusan file di luar direktori unggahan.
        $real = realpath(ROOT_PATH . '/public/' . ltrim($relative, '/'));
        $base = realpath(ROOT_PATH . '/public/uploads');
        if ($real && $base && str_starts_with($real, $base) && is_file($real)) {
            @unlink($real);
        }
    }
}