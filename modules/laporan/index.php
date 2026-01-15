<?php
// Default tanggal hari ini
$tgl_awal  = $_POST['tgl_awal'] ?? date('Y-m-01'); // Tanggal 1 bulan ini
$tgl_akhir = $_POST['tgl_akhir'] ?? date('Y-m-d');  // Hari ini

$query = "SELECT r.*, s.nama_lengkap, k.nama_kelas, p.nama_poin, p.jenis, p.skor 
          FROM riwayat_poin r
          JOIN siswa s ON r.id_siswa = s.id
          JOIN kelas k ON s.id_kelas = k.id
          JOIN poin_kategori p ON r.id_poin = p.id
          WHERE r.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
          ORDER BY r.tanggal DESC";
$data = mysqli_query($koneksi, $query);
?>

<div class="content-header"><h1 class="m-0">Pusat Laporan & Analisis</h1></div>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-6">
                <div class="card card-danger">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-exclamation-circle"></i> Laporan Pelanggaran & Poin</h3></div>
                    <form action="modules/laporan/cetak_poin.php" method="get" target="_blank">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Dari Tanggal</label>
                                <input type="date" name="tgl_awal" class="form-control" value="<?= date('Y-m-01') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Sampai Tanggal</label>
                                <input type="date" name="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Format Laporan</label>
                                <select name="format" class="form-control">
                                    <option value="pdf">PDF (Siap Cetak)</option>
                                    <option value="excel">Excel (Spreadsheet)</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-danger btn-block">Buat Laporan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-success">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-check"></i> Laporan Rekap Absensi</h3></div>
                    <form action="modules/laporan/cetak_absensi.php" method="get" target="_blank">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Pilih Kelas</label>
                                <select name="id_kelas" class="form-control" required>
                                    <?php 
                                    $k_query = mysqli_query($koneksi, "SELECT * FROM kelas");
                                    while($k = mysqli_fetch_assoc($k_query)){
                                        echo "<option value='".$k['id']."'>".$k['nama_kelas']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Bulan</label>
                                <input type="month" name="bulan" class="form-control" value="<?= date('Y-m') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Format Laporan</label>
                                <select name="format" class="form-control">
                                    <option value="pdf">PDF (Siap Cetak)</option>
                                    <option value="excel">Excel (Spreadsheet)</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success btn-block">Buat Laporan</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>