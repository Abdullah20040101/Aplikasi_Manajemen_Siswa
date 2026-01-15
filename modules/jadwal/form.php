<?php
// Ambil semua data master untuk dropdown
$q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas");
$q_mapel = mysqli_query($koneksi, "SELECT * FROM mapel");
$q_guru  = mysqli_query($koneksi, "SELECT * FROM guru WHERE role='guru'");
$q_jam   = mysqli_query($koneksi, "SELECT * FROM jam_pelajaran ORDER BY jam_mulai ASC");
?>
<div class="content-header"><h1 class="m-0">Set Jadwal Baru</h1></div>
<section class="content">
    <div class="card card-success">
        <form action="modules/jadwal/proses.php" method="post">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kelas</label>
                            <select name="id_kelas" class="form-control" required>
                                <?php foreach($q_kelas as $k): ?><option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Hari</label>
                            <select name="hari" class="form-control" required>
                                <option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option><option>Sabtu</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jam Ke-</label>
                            <select name="id_jam" class="form-control" required>
                                <?php foreach($q_jam as $j): ?>
                                    <option value="<?= $j['id'] ?>"><?= $j['nama_sesi'] ?> (<?= date('H:i', strtotime($j['jam_mulai'])) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                         <div class="form-group">
                            <label>Ruangan</label>
                            <input type="text" name="ruangan" class="form-control" placeholder="Contoh: R.201">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mata Pelajaran</label>
                    <select name="id_mapel" class="form-control" required>
                        <?php foreach($q_mapel as $m): ?><option value="<?= $m['id'] ?>"><?= $m['nama_mapel'] ?> (<?= $m['kode_mapel'] ?>)</option><?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Guru Pengajar</label>
                    <select name="id_guru" class="form-control" required>
                        <?php foreach($q_guru as $g): ?><option value="<?= $g['id'] ?>"><?= $g['nama_lengkap'] ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="simpan" class="btn btn-success">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</section>