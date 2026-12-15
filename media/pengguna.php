<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';

$cari  = trim($_GET['cari'] ?? '');
$peran = $_GET['peran'] ?? '';

$sql = 'SELECT u.id_pengguna, u.nama_lengkap, u.nomor_identitas, u.surel, u.peran, u.dibuat_pada,
               (SELECT COUNT(*) FROM pengajuan p WHERE p.id_pengguna = u.id_pengguna) AS jml_pengajuan,
               (SELECT COUNT(*) FROM riwayat_verifikasi r WHERE r.id_pemeriksa = u.id_pengguna)
             + (SELECT COUNT(*) FROM publikasi pb WHERE pb.id_penerbit = u.id_pengguna) AS jml_tindakan
        FROM pengguna u WHERE 1';
$tipe = '';
$param = [];
if ($cari !== '') {
    $sql .= ' AND (u.nama_lengkap LIKE ? OR u.nomor_identitas LIKE ? OR u.surel LIKE ?)';
    $pola = '%' . $cari . '%';
    $tipe .= 'sss';
    array_push($param, $pola, $pola, $pola);
}
if (in_array($peran, ['mahasiswa', 'media'], true)) {
    $sql .= ' AND u.peran = ?';
    $tipe .= 's';
    $param[] = $peran;
}
$sql .= ' ORDER BY u.peran DESC, u.nama_lengkap';
$st = $db->prepare($sql);
if ($param) {
    $st->bind_param($tipe, ...$param);
}
$st->execute();
$daftar = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$isian = ambil_isian();
$judul = 'Pengguna';
$aktif = 'pengguna';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-people"></i> Pengguna</h1>
        <p>Kelola akun mahasiswa dan Tim Media. Akun Tim Media hanya dapat dibuat dari halaman ini.</p>
    </div>
</div>

<div class="grid-samping">
    <section class="kartu">
        <form class="filter" method="get">
            <input type="search" name="cari" placeholder="Cari nama, NIM, atau email" value="<?= e($cari) ?>">
            <select name="peran" aria-label="Peran">
                <option value="">Semua peran</option>
                <option value="mahasiswa" <?= $peran === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="media" <?= $peran === 'media' ? 'selected' : '' ?>>Tim Media</option>
            </select>
            <button class="tombol tombol-utama"><i class="bi bi-search"></i> Cari</button>
        </form>
        <div class="tabel-gulir">
            <table class="tabel">
                <thead><tr><th>Nama</th><th>NIM/ID</th><th>Email</th><th>Peran</th><th>Pengajuan</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($daftar as $u): ?>
                    <tr>
                        <td><?= e($u['nama_lengkap']) ?><br><small class="redup">Sejak <?= tgl($u['dibuat_pada']) ?></small></td>
                        <td><?= e($u['nomor_identitas'] ?: '-') ?></td>
                        <td><?= e($u['surel']) ?></td>
                        <td><?= $u['peran'] === 'media' ? '<span class="badge b-media">Tim Media</span>' : '<span class="badge b-akademik">Mahasiswa</span>' ?></td>
                        <td><?= (int) $u['jml_pengajuan'] ?></td>
                        <td>
                            <?php if ((int) $u['id_pengguna'] === $pengguna['id']): ?>
                                <small class="redup">Akun Anda</small>
                            <?php elseif ($u['jml_pengajuan'] == 0 && $u['jml_tindakan'] == 0): ?>
                                <form action="<?= url('aksi/hapus_pengguna.php') ?>" method="post" data-konfirmasi="Hapus akun <?= e($u['nama_lengkap']) ?>?">
                                    <?= input_csrf() ?>
                                    <input type="hidden" name="id_pengguna" value="<?= (int) $u['id_pengguna'] ?>">
                                    <button class="tombol tombol-bahaya kecil"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            <?php else: ?>
                                <small class="redup" title="Akun yang memiliki data tidak dapat dihapus">Memiliki data</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$daftar): ?>
                    <tr><td colspan="6" class="kosong">Tidak ada pengguna yang cocok.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="kartu">
        <h2 class="judul-kartu"><i class="bi bi-person-plus"></i> Tambah Akun Tim Media</h2>
        <form action="<?= url('aksi/simpan_pengguna.php') ?>" method="post" data-validasi novalidate>
            <?= input_csrf() ?>
            <div class="kolom">
                <label for="nama_lengkap">Nama lengkap <span class="wajib">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150" value="<?= e($isian['nama_lengkap'] ?? '') ?>" required>
            </div>
            <div class="kolom">
                <label for="nomor_identitas">Nomor identitas/NIP <em>(opsional)</em></label>
                <input type="text" id="nomor_identitas" name="nomor_identitas" maxlength="30" value="<?= e($isian['nomor_identitas'] ?? '') ?>">
            </div>
            <div class="kolom">
                <label for="surel">Email <span class="wajib">*</span></label>
                <input type="email" id="surel" name="surel" maxlength="150" value="<?= e($isian['surel'] ?? '') ?>" required>
            </div>
            <div class="kolom">
                <label for="kata_sandi">Password <span class="wajib">*</span></label>
                <input type="password" id="kata_sandi" name="kata_sandi" minlength="8" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            </div>
            <div class="kolom">
                <label for="konfirmasi_sandi">Konfirmasi password <span class="wajib">*</span></label>
                <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" data-cocok="kata_sandi" required autocomplete="new-password">
            </div>
            <button class="tombol tombol-utama penuh"><i class="bi bi-person-plus"></i> Buat Akun</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
