<?php
$siswa = mysqli_query($koneksi, "SELECT s.id, s.nama_lengkap, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas=k.id ORDER BY s.nama_lengkap ASC");
$poin  = mysqli_query($koneksi, "SELECT * FROM poin_kategori ORDER BY jenis, nama_poin ASC");
?>
<div class="content-header"><h1 class="m-0">Input Pelanggaran / Prestasi</h1></div>
<section class="content">
    <div class="card card-warning">
        <form action="modules/poin/proses.php" method="post">
            <div class="card-body">
                <div class="form-group">
                    <label>Pilih Siswa</label>
                    <select name="id_siswa" class="form-control select2" required> <option value="">-- Cari Siswa --</option>
                        <?php foreach($siswa as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= $s['nama_lengkap'] ?> (<?= $s['nama_kelas'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jenis Pelanggaran/Prestasi</label>
                    <select name="id_poin" class="form-control" required>
                         <option value="">-- Pilih Kasus --</option>
                        <?php foreach($poin as $p): ?>
                            <option value="<?= $p['id'] ?>" style="color:<?= $p['jenis']=='Prestasi'?'green':'red' ?>">
                                [<?= $p['jenis'] ?>] <?= $p['nama_poin'] ?> (Skor: <?= $p['skor'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Keterangan Tambahan</label>
                    <textarea name="keterangan" class="form-control" placeholder="Kronologi kejadian..."></textarea>
                </div>
                <div class="form-group">
                    <label>Tanggal Kejadian</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="simpan_transaksi" class="btn btn-warning">Simpan Data</button>
            </div>
        </form>
    </div>
</section>