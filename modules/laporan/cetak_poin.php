<?php
include '../../config/koneksi.php';

$tgl_awal  = $_GET['tgl_awal'];
$tgl_akhir = $_GET['tgl_akhir'];
$format    = $_GET['format'];

// HEADER EXCEL (Jika format excel dipilih)
if($format == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Poin_$tgl_awal-$tgl_akhir.xls");
}

// QUERY RELASI & ANALISIS
$query = "SELECT r.*, s.nama_lengkap, s.nis, k.nama_kelas, p.nama_poin, p.jenis, p.skor 
          FROM riwayat_poin r
          JOIN siswa s ON r.id_siswa = s.id
          JOIN kelas k ON s.id_kelas = k.id
          JOIN poin_kategori p ON r.id_poin = p.id
          WHERE r.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
          ORDER BY r.tanggal ASC";
$data = mysqli_query($koneksi, $query);

// VARIABEL ANALISIS
$total_pelanggaran = 0;
$total_prestasi = 0;
$total_skor = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Poin</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .analisis { width: 50%; float: right; margin-top: 20px; }
        
        /* Tombol print disembunyikan saat dicetak */
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    

    <div class="header">
        <h2>LAPORAN DATA POIN SISWA</h2>
        <p>Periode: <?= date('d-m-Y', strtotime($tgl_awal)) ?> s/d <?= date('d-m-Y', strtotime($tgl_akhir)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th>
                <th>Jenis Kasus</th><th>Keterangan</th><th>Skor</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($row = mysqli_fetch_assoc($data)): 
                // Hitung Analisis
                if($row['jenis'] == 'Pelanggaran') $total_pelanggaran++;
                else $total_prestasi++;
                $total_skor += $row['skor'];
            ?>
            <tr>
                <td align="center"><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['nis'] ?></td>
                <td><?= $row['nama_lengkap'] ?></td>
                <td><?= $row['nama_kelas'] ?></td>
                <td>
                    <?= $row['nama_poin'] ?> 
                    (<?= $row['jenis'] ?>)
                </td>
                <td><?= $row['keterangan'] ?></td>
                <td align="center" style="color: <?= $row['skor']<0 ? 'red':'green' ?>">
                    <?= $row['skor'] ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <h3>Analisis Ringkas:</h3>
        <table style="width: 50%;">
            <tr>
                <td>Total Kejadian Pelanggaran</td>
                <td>: <b><?= $total_pelanggaran ?> Kasus</b></td>
            </tr>
            <tr>
                <td>Total Prestasi Diraih</td>
                <td>: <b><?= $total_prestasi ?> Prestasi</b></td>
            </tr>
            <tr>
                <td>Akumulasi Skor Periode Ini</td>
                <td>: <b><?= $total_skor ?> Poin</b></td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 50px; text-align: right; width: 90%;">
        <p>Banjarmasin, <?= date('d F Y') ?></p>       
        Kepala Kesiswaan
        <br><br><br><br>
        <p>(_______________________)</p>
    </div>

</body>
</html>