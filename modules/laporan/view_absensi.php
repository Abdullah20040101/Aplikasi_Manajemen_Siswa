<?php
// Ambil data kelas untuk dropdown
$kelas_query = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Laporan Absensi</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Laporan Absensi</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-8">
        
        <div class="card card-success card-outline">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-calendar-check mr-1"></i>
              Filter Data Absensi
            </h3>
          </div>
          
          <form action="modules/laporan/cetak_absensi.php" method="get" target="_blank">
            <div class="card-body">
              <div class="callout callout-success">
                <h5><i class="fas fa-info"></i> Catatan:</h5>
                <p>Laporan ini menampilkan rekapitulasi kehadiran (Hadir, Sakit, Izin, Alpa) per siswa dalam satu bulan penuh.</p>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Pilih Kelas</label>
                <div class="col-sm-9">
                  <select name="id_kelas" class="form-control" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php while($k = mysqli_fetch_assoc($kelas_query)): ?>
                      <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Bulan & Tahun</label>
                <div class="col-sm-9">
                  <input type="month" name="bulan" class="form-control" value="<?= date('Y-m') ?>" required>
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Format Laporan</label>
                <div class="col-sm-9">
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="format" value="pdf" checked>
                    <label class="form-check-label"><i class="fas fa-file-pdf text-danger"></i> PDF (Siap Cetak)</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="format" value="excel">
                    <label class="form-check-label"><i class="fas fa-file-excel text-success"></i> Excel (Spreadsheet)</label>
                  </div>
                </div>
              </div>

            </div>
            <div class="card-footer text-right">
              <button type="submit" class="btn btn-success">
                <i class="fas fa-print"></i> Cetak Laporan
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>