<?php
// Ambil data kategori
$query = mysqli_query($koneksi, "SELECT * FROM poin_kategori ORDER BY jenis ASC, nama_poin ASC");
?>

<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Kategori Poin (Master Data)</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="card card-primary card-outline">
        <div class="card-header">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-tambah-poin">
                <i class="fas fa-plus"></i> Tambah Kategori Baru
            </button>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">No</th>
                        <th>Nama Pelanggaran / Prestasi</th>
                        <th>Jenis</th>
                        <th>Skor Poin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_poin'] ?></td>
                        <td>
                            <?php if($row['jenis'] == 'Prestasi'): ?>
                                <span class="badge badge-success">Prestasi</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Pelanggaran</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <b><?= $row['skor'] ?></b>
                        </td>
                        <td>
                            <a href="modules/poin/proses.php?aksi=hapus_kategori&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>

<div class="modal fade" id="modal-tambah-poin">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Kategori Poin</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="modules/poin/proses.php" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Terlambat / Juara Lomba" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis</label>
                        <select name="jenis" class="form-control" required>
                            <option value="Pelanggaran">Pelanggaran (Mengurangi Poin)</option>
                            <option value="Prestasi">Prestasi (Menambah Poin)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Skor Poin</label>
                        <input type="number" name="skor" class="form-control" placeholder="Contoh: -10 atau 50" required>
                        <small class="text-muted">Gunakan tanda minus (-) untuk pelanggaran, misal: -10</small>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_kategori" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>