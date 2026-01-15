<?php
include '../../config/koneksi.php';

$id_kelas = $_GET['id_kelas'];
$bulan    = $_GET['bulan']; // Format Y-m (2024-01)
$format   = $_GET['format'];

// Ambil Nama Kelas
$k = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_kelas FROM kelas WHERE id='$id_kelas'"));
$nama_kelas = $k['nama_kelas'];

if($format == 'excel'){
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Rekap_Absen_$nama_kelas-$bulan.xls");
}

// QUERY ANALISIS REKAP (Menghitung Jumlah H, S, I, A per siswa)
$query = "SELECT s.nis, s.nama_lengkap,
            SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) as jum_h,
            SUM(CASE WHEN a.status = 'S' THEN 1 ELSE 0 END) as jum_s,
            SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) as jum_i,
            SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as jum_a
          FROM siswa s
          LEFT JOIN absensi a ON s.id = a.id_siswa AND DATE_FORMAT(a.tanggal, '%Y-%m') = '$bulan'
          WHERE s.id_kelas = '$id_kelas'
          GROUP BY s.id
          ORDER BY s.nama_lengkap ASC";
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; }
        .text-left { text-align: left; }
        
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    

    <center>
        <h2>LAPORAN ABSENSI SISWA</h2>
        <h3>Kelas: <?= $nama_kelas ?> | Periode: <?= date('F Y', strtotime($bulan)) ?></h3>
    </center>
    <br>

    <table>
        <thead>
            <tr>
                <th rowspan="2" width="5%">No</th>
                <th rowspan="2" width="15%">NIS</th>
                <th rowspan="2" class="text-left">Nama Siswa</th>
                <th colspan="4">Rekapitulasi Kehadiran</th>
                <th rowspan="2">Persentase<br>Kehadiran</th>
            </tr>
            <tr>
                <th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($row = mysqli_fetch_assoc($data)): 
                // Hitung Persentase (Hadir / Total Hari Efektif * 100)
                // Asumsi hari efektif adalah total data yang masuk untuk siswa tersebut
                $total_hari = $row['jum_h'] + $row['jum_s'] + $row['jum_i'] + $row['jum_a'];
                $persen = $total_hari > 0 ? round(($row['jum_h'] / $total_hari) * 100) : 0;
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nis'] ?></td>
                <td class="text-left"><?= $row['nama_lengkap'] ?></td>
                <td><?= $row['jum_h'] ?></td>
                <td><?= $row['jum_s'] ?></td>
                <td><?= $row['jum_i'] ?></td>
                <td style="color:red; font-weight:bold;"><?= $row['jum_a'] ?></td>
                <td><?= $persen ?>%</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <small><i>*Persentase dihitung dari total hari absensi yang tercatat di sistem.</i></small>
    </div>

</body>
</html>