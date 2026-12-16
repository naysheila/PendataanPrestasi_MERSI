<?php
// Fungsi bersama untuk data pengajuan (dipakai halaman dan aksi)

function ambil_pengajuan(mysqli $db, int $id, bool $kunci = false): ?array
{
    $sql = 'SELECT p.*, u.nama_lengkap, u.nomor_identitas, u.surel
            FROM pengajuan p JOIN pengguna u ON u.id_pengguna = p.id_pengguna
            WHERE p.id_pengajuan = ?' . ($kunci ? ' FOR UPDATE' : '');
    $st = $db->prepare($sql);
    $st->bind_param('i', $id);
    $st->execute();
    return $st->get_result()->fetch_assoc() ?: null;
}

function jumlah_riwayat(mysqli $db, int $id): int
{
    $st = $db->prepare('SELECT COUNT(*) FROM riwayat_verifikasi WHERE id_pengajuan = ?');
    $st->bind_param('i', $id);
    $st->execute();
    return (int) $st->get_result()->fetch_row()[0];
}

// Terkirim tanpa riwayat keputusan boleh diubah/dihapus; Tolak boleh diperbaiki
function boleh_diubah(mysqli $db, array $p): bool
{
    return $p['status'] === 'tolak'
        || ($p['status'] === 'terkirim' && jumlah_riwayat($db, (int) $p['id_pengajuan']) === 0);
}

function boleh_dihapus(mysqli $db, array $p): bool
{
    return $p['status'] === 'terkirim' && jumlah_riwayat($db, (int) $p['id_pengajuan']) === 0;
}

function riwayat_pengajuan(mysqli $db, int $id): array
{
    $st = $db->prepare('SELECT r.*, u.nama_lengkap AS pemeriksa FROM riwayat_verifikasi r
                        JOIN pengguna u ON u.id_pengguna = r.id_pemeriksa
                        WHERE r.id_pengajuan = ? ORDER BY r.diperiksa_pada DESC, r.id_verifikasi DESC');
    $st->bind_param('i', $id);
    $st->execute();
    return $st->get_result()->fetch_all(MYSQLI_ASSOC);
}

function publikasi_pengajuan(mysqli $db, int $id): array
{
    $st = $db->prepare('SELECT pb.*, u.nama_lengkap AS penerbit FROM publikasi pb
                        JOIN pengguna u ON u.id_pengguna = pb.id_penerbit
                        WHERE pb.id_pengajuan = ? ORDER BY pb.diterbitkan_pada DESC');
    $st->bind_param('i', $id);
    $st->execute();
    return $st->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Mengembalikan [data bersih, daftar galat]
// Mengembalikan [data bersih, daftar galat]
function validasi_pengajuan(array $in): array
{
    $d = [];
    foreach (['judul', 'kategori', 'subkategori', 'subkategori_lainnya', 'nama_kegiatan', 'penyelenggara',
              'tanggal_kegiatan', 'lokasi', 'tingkat_kegiatan', 'capaian', 'deskripsi', 'tautan_bukti',
              'tautan_foto_mahasiswa', 'nama_dospem', 'nip_dospem', 'tautan_foto_dospem'] as $k) {
        $d[$k] = trim((string) ($in[$k] ?? ''));
    }
    $g = [];

    if ($d['judul'] === '' || mb_strlen($d['judul']) > 255) {
        $g['judul'] = 'Judul prestasi wajib diisi (maksimal 255 karakter).';
    }
    if (!isset(KATEGORI[$d['kategori']])) {
        $g['kategori'] = 'Pilih kategori yang valid.';
    } elseif ($d['subkategori'] === 'Lainnya') {
        if ($d['subkategori_lainnya'] === '' || mb_strlen($d['subkategori_lainnya']) > 100) {
            $g['subkategori_lainnya'] = 'Tuliskan subkategori lainnya (maksimal 100 karakter).';
        } else {
            // Simpan teks custom ke kolom subkategori
            $d['subkategori'] = $d['subkategori_lainnya'];
        }
    } elseif (!in_array($d['subkategori'], SUBKATEGORI[$d['kategori']], true)) {
        $g['subkategori'] = 'Subkategori tidak sesuai dengan kategori.';
    }

    if ($d['nama_kegiatan'] === '' || mb_strlen($d['nama_kegiatan']) > 255) {
        $g['nama_kegiatan'] = 'Nama kegiatan wajib diisi (maksimal 255 karakter).';
    }
    if ($d['penyelenggara'] === '' || mb_strlen($d['penyelenggara']) > 150) {
        $g['penyelenggara'] = 'Penyelenggara wajib diisi (maksimal 150 karakter).';
    }
    $tanggal = DateTime::createFromFormat('!Y-m-d', $d['tanggal_kegiatan']);
    if (!$tanggal || $tanggal->format('Y-m-d') !== $d['tanggal_kegiatan']) {
        $g['tanggal_kegiatan'] = 'Tanggal kegiatan tidak valid.';
    } elseif ($d['tanggal_kegiatan'] > date('Y-m-d')) {
        $g['tanggal_kegiatan'] = 'Tanggal kegiatan tidak boleh melewati hari ini.';
    }
    if (mb_strlen($d['lokasi']) > 150) {
        $g['lokasi'] = 'Lokasi maksimal 150 karakter.';
    }
    if (!isset(TINGKAT[$d['tingkat_kegiatan']])) {
        $g['tingkat_kegiatan'] = 'Pilih tingkat kegiatan yang valid.';
    }
    if ($d['capaian'] === '' || mb_strlen($d['capaian']) > 150) {
        $g['capaian'] = 'Capaian wajib diisi (maksimal 150 karakter).';
    }
    if ($d['deskripsi'] === '') {
        $g['deskripsi'] = 'Deskripsi wajib diisi.';
    }
    if ($d['tautan_bukti'] !== '' && !url_valid($d['tautan_bukti'])) {
        $g['tautan_bukti'] = 'Tautan sertifikat/bukti harus berupa URL yang diawali http:// atau https://.';
    }
    if ($d['tautan_foto_mahasiswa'] !== '' && !url_valid($d['tautan_foto_mahasiswa'])) {
        $g['tautan_foto_mahasiswa'] = 'Tautan foto mahasiswa harus berupa URL yang diawali http:// atau https://.';
    }
    if (mb_strlen($d['nama_dospem']) > 150) {
        $g['nama_dospem'] = 'Nama dosen pembimbing maksimal 150 karakter.';
    }
    if (mb_strlen($d['nip_dospem']) > 50) {
        $g['nip_dospem'] = 'NIP/NIDN dosen pembimbing maksimal 50 karakter.';
    }
    if ($d['tautan_foto_dospem'] !== '' && !url_valid($d['tautan_foto_dospem'])) {
        $g['tautan_foto_dospem'] = 'Tautan foto dosen pembimbing harus berupa URL yang diawali http:// atau https://.';
    }

    foreach (['lokasi', 'tautan_bukti', 'tautan_foto_mahasiswa', 'nama_dospem', 'nip_dospem', 'tautan_foto_dospem'] as $ops) {
        $d[$ops] = $d[$ops] === '' ? null : $d[$ops];
    }
    return [$d, $g];
}