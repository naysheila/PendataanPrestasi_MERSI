<?php
require __DIR__ . '/../pemeriksaan/cek_mahasiswa.php';
wajib_post();

[$d, $galat] = validasi_pengajuan($_POST);
if ($galat) {
    simpan_isian($d + ['_galat' => $galat]);
    pesan('bahaya', 'Pengajuan belum tersimpan. Periksa kembali isian yang ditandai.');
    alihkan('mahasiswa/tambah_pengajuan.php');
}

// Status otomatis 'terkirim' (nilai bawaan kolom)
$st = $db->prepare('INSERT INTO pengajuan (id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara,
                    tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$st->bind_param('isssssssssss', $pengguna['id'], $d['kategori'], $d['subkategori'], $d['judul'], $d['nama_kegiatan'],
    $d['penyelenggara'], $d['tanggal_kegiatan'], $d['lokasi'], $d['tingkat_kegiatan'], $d['capaian'],
    $d['deskripsi'], $d['tautan_bukti']);
$st->execute();

pesan('sukses', 'Pengajuan berhasil dikirim dan menunggu pemeriksaan Tim Media.');
alihkan('mahasiswa/detail_pengajuan.php?id=' . $db->insert_id);
