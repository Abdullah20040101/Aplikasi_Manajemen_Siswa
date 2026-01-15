<?php
// Karena ini file terpisah (link target _blank), kita harus include koneksi lagi
include '../../config/koneksi.php';

$tgl_awal  = $_GET['tgl_awal'];
$tgl_akhir = $_GET['tgl_akhir'];

// Header agar dibaca sebagai Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Poin_$tgl_awal-sd-$tgl_akhir.xls");

$query = "SELECT r.*, s.nama_lengkap, k.nama_kelas, p.nama_poin, p.jenis, p.skor 
          FROM riwayat_poin r
          JOIN siswa s ON r.id_siswa = s.id
          JOIN kelas k ON s.id_kelas = k.id
          JOIN poin_kategori p ON r.id_poin = p.id
          WHERE r.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
$data = mysqli_query($koneksi, $query);
?>

<h3 style="text-align: center;">Laporan Poin Siswa</h3>
<p style="text-align: center;">Periode: <?= $tgl_awal ?> s/d <?= $tgl_akhir ?></p>

<table border="1" cellpadding="5" cellspacing="0" style="width: 100%;">
    <thead>
        <tr style="background-color: #eee; font-weight: bold;">
            <th>No</th>
            <th>Tanggal</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Kasus</th>
            <th>Jenis</th>
            <th>Skor</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['nis'] ?? '-' ?></td> <td><?= $row['nama_lengkap'] ?></td>
            <td><?= $row['nama_kelas'] ?></td>
            <td><?= $row['nama_poin'] ?></td>
            <td><?= $row['jenis'] ?></td>
            <td style="color: <?= $row['skor'] < 0 ? 'red' : 'green' ?>"><?= $row['skor'] ?></td>
            <td><?= $row['keterangan'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>