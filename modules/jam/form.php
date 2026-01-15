<div class="content-header"><h1 class="m-0">Tambah Sesi Jam</h1></div>
<section class="content">
    <div class="card card-primary">
        <form action="modules/jam/proses.php" method="post">
            <div class="card-body">
                <div class="form-group">
                    <label>Nama Sesi</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Jam Ke-1 / Istirahat" required>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Jam Mulai</label>
                            <input type="time" name="mulai" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Jam Selesai</label>
                            <input type="time" name="selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</section>