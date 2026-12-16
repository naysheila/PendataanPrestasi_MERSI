<?php
// Sesuaikan dengan MySQL di Laragon (bawaan: root tanpa kata sandi)
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '23#juli#2007';
const DB_NAME = 'rams';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Makassar');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi basis data gagal. Pastikan MySQL berjalan dan basis_data/rams.sql sudah diimpor.');
}

// URL dasar aplikasi, dihitung dari lokasi folder (jalan di localhost/rams/ maupun rams.test/)
$akar_web = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$akar_app = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
define('BASE', rtrim(substr($akar_app, strlen($akar_web)), '/') . '/');

require __DIR__ . '/data_pilihan.php';
require __DIR__ . '/pengajuan.php';

function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function url(string $jalur = ''): string
{
    return BASE . ltrim($jalur, '/');
}

function alihkan(string $jalur): void
{
    header('Location: ' . url($jalur));
    exit;
}

function pesan(string $jenis, string $isi): void
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'isi' => $isi];
}

function ambil_pesan(): ?array
{
    $p = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $p;
}

function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function input_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

// Dipanggil di awal setiap file aksi (POST)
function wajib_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(token_csrf(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Menyimpan isian formulir agar tidak hilang saat validasi gagal
function simpan_isian(array $data): void
{
    $_SESSION['isian'] = $data;
}

function ambil_isian(): array
{
    $d = $_SESSION['isian'] ?? [];
    unset($_SESSION['isian']);
    return $d;
}

function url_valid(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false
        && preg_match('#^https?://#i', $url) === 1
        && strlen($url) <= 500;
}

function tgl(?string $tanggal, bool $jam = false): string
{
    if (!$tanggal) {
        return '-';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    $hasil = date('d', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    return $jam ? $hasil . ', ' . date('H:i', $t) : $hasil;
}

function lencana_status(string $status): string
{
    $peta = [
        'terkirim' => ['b-terkirim', 'bi-send', 'Terkirim'],
        'tolak'    => ['b-tolak', 'bi-x-lg', 'Tolak'],
        'terbit'   => ['b-terbit', 'bi-check-lg', 'Terbit'],
    ];
    [$kelas, $ikon, $label] = $peta[$status] ?? ['', 'bi-question', $status];
    return '<span class="badge ' . $kelas . '"><i class="bi ' . $ikon . '"></i> ' . $label . '</span>';
}

function lencana_kategori(string $kategori): string
{
    return $kategori === 'akademik'
        ? '<span class="badge b-akademik">Akademik</span>'
        : '<span class="badge b-nonakademik">Non-Akademik</span>';
}

// Jumlah pengajuan per status; $id_pengguna null = seluruh mahasiswa
function statistik(mysqli $db, ?int $id_pengguna = null): array
{
    $hasil = ['total' => 0, 'terkirim' => 0, 'tolak' => 0, 'terbit' => 0];
    if ($id_pengguna === null) {
        $q = $db->query('SELECT status, COUNT(*) n FROM pengajuan GROUP BY status');
    } else {
        $st = $db->prepare('SELECT status, COUNT(*) n FROM pengajuan WHERE id_pengguna = ? GROUP BY status');
        $st->bind_param('i', $id_pengguna);
        $st->execute();
        $q = $st->get_result();
    }
    foreach ($q as $b) {
        $hasil[$b['status']] = (int) $b['n'];
        $hasil['total'] += (int) $b['n'];
    }
    return $hasil;
}
