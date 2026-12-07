<?php
if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string {
        return BASEURL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('take_flash')) {
    function take_flash(): ?array {
        if (empty($_SESSION['flash'])) return null;
        $f = $_SESSION['flash']; 
        unset($_SESSION['flash']); 
        return $f;
    }
}
if (!function_exists('pesan_terkunci')) {
    function pesan_terkunci(int $menit): string {
        return 'Akun terkunci karena terlalu banyak percobaan gagal. Coba lagi dalam ' . $menit . ' menit.';
    }
}

if (!function_exists('pesan_gagal_percobaan')) {
    function pesan_gagal_percobaan(string $pesan, array $hasil): string {
        if ($hasil['locked']) {
            return 'Terlalu banyak percobaan gagal. Akun dikunci selama ' . User::LOCK_MINUTES . ' menit.';
        }
        return $pesan . ' Sisa percobaan: ' . $hasil['remaining'] . '.';
    }
}

if (!function_exists('normalisasi_nama')) {
    // Samakan huruf besar/kecil dan spasi berlebih sebelum membandingkan nama.
    function normalisasi_nama(string $nama): string {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $nama)));
    }
}

if (!function_exists('batas_nilai_huruf')) {
    function batas_nilai_huruf(): array {
        return ['A' => 80, 'B' => 70, 'C' => 60, 'D' => 50, 'E' => 0];
    }
}

if (!function_exists('konversi_nilai_huruf')) {
    function konversi_nilai_huruf(int $nilaiAngka): string {
        foreach (batas_nilai_huruf() as $nilaiHuruf => $batasMinimum) {
            if ($nilaiAngka >= $batasMinimum) {
                return $nilaiHuruf;
            }
        }
        return 'E';
    }
}

if (!function_exists('bobot_nilai_huruf')) {
    function bobot_nilai_huruf(string $nilaiHuruf): float {
        return ['A' => 4.0, 'B' => 3.0, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0][$nilaiHuruf] ?? 0.0;
    }
}

if (!function_exists('write_log')) {
    function write_log(string $message, string $level = 'INFO'): void {
        $logDir = ROOT_PATH . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        $logFile = $logDir . '/app_' . date('Y-m-d') . '.log';
        $time = date('Y-m-d H:i:s');
        $logEntry = "[$time] [$level] $message" . PHP_EOL;
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}