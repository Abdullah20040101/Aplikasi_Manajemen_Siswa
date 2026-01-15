<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Laporan Poin Siswa</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Laporan Poin</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-8">
        
        <div class="card card-danger card-outline">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-exclamation-triangle mr-1"></i>
              Filter Pelanggaran & Prestasi
            </h3>
          </div>
          
          <form action="modules/laporan/cetak_poin.php" method="get" target="_blank">
            <div class="card-body">
              <div class="callout callout-danger">
                <h5><i class="fas fa-info"></i> Catatan:</h5>
                <p>Laporan ini menampilkan daftar pelanggaran dan prestasi siswa beserta skor dan analisis ringkas dalam periode tertentu.</p>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Dari Tanggal</label>
                <div class="col-sm-9">
                  <input type="date" name="tgl_awal" class="form-control" value="<?= date('Y-m-01') ?>" required>
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Sampai Tanggal</label>
                <div class="col-sm-9">
                  <input type="date" name="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>" required>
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
              <button type="submit" class="btn btn-danger">
                <i class="fas fa-print"></i> Cetak Laporan
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>