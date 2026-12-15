<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';
wajib_post();

$id = (int) ($_POST['id_pengajuan'] ?? 0);
[$d, $galat] = validasi_pengajuan($_POST);
if ($galat) {
    simpan_isian($d + ['_galat' => $galat]);
    pesan('bahaya', 'Perubahan belum tersimpan. Periksa kembali isian yang ditandai.');
    alihkan('mahasiswa/ubah_pengajuan.php?id=' . $id);
}

$db->begin_transaction();
// Kunci baris dan periksa ulang status aktual saat penyimpanan
$p = ambil_pengajuan($db, $id, true);
if (!$p || (int) $p['id_pengguna'] !== $pengguna['id']) {
    $db->rollback();
    pesan('bahaya', 'Pengajuan tidak ditemukan.');
    alihkan('mahasiswa/pengajuan.php');
}
if (!boleh_diubah($db, $p)) {
    $db->rollback();
    pesan('peringatan', 'Pengajuan sudah diproses Tim Media sehingga tidak dapat diubah.');
    alihkan('mahasiswa/detail_pengajuan.php?id=' . $id);
}

// Perbaikan pengajuan Tolak dikirim ulang menjadi Terkirim; riwayat keputusan tetap disimpan
$st = $db->prepare("UPDATE pengajuan SET kategori = ?, subkategori = ?, judul = ?, nama_kegiatan = ?, penyelenggara = ?,
                    tanggal_kegiatan = ?, lokasi = ?, tingkat_kegiatan = ?, capaian = ?, deskripsi = ?, tautan_bukti = ?,
                    status = 'terkirim' WHERE id_pengajuan = ?");
$st->bind_param('sssssssssssi', $d['kategori'], $d['subkategori'], $d['judul'], $d['nama_kegiatan'], $d['penyelenggara'],
    $d['tanggal_kegiatan'], $d['lokasi'], $d['tingkat_kegiatan'], $d['capaian'], $d['deskripsi'], $d['tautan_bukti'], $id);
$st->execute();
$db->commit();

pesan('sukses', $p['status'] === 'tolak'
    ? 'Pengajuan berhasil diperbaiki dan dikirim ulang.'
    : 'Perubahan pengajuan berhasil disimpan.');
alihkan('mahasiswa/detail_pengajuan.php?id=' . $id);
