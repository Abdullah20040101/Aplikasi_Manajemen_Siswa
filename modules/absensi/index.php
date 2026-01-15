<?php
// --- LOGIC DATA ---
$kelas = mysqli_query($koneksi, "SELECT * FROM kelas");
$id_kelas = $_GET['kelas_id'] ?? '';
$tgl      = $_GET['tanggal'] ?? date('Y-m-d');

$siswa = [];
$data_absen = []; 

if($id_kelas) {
    // 1. Ambil Siswa
    $siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_kelas='$id_kelas' ORDER BY nama_lengkap ASC");
    
    // 2. Ambil Data Absensi yg sudah ada
    $query_absen = mysqli_query($koneksi, "SELECT * FROM absensi WHERE id_kelas='$id_kelas' AND tanggal='$tgl'");
    while($row = mysqli_fetch_assoc($query_absen)) {
        $data_absen[$row['id_siswa']] = $row['status'];
    }
}
?>

<div class="content-header">
    <h1 class="m-0">Input & Data Absensi</h1>
</div>

<section class="content">
    <div class="container-fluid">
        
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-filter"></i> Pilih Kelas & Tanggal</h3>
            </div>
            <div class="card-body">
                <form action="" method="get" class="form-inline">
                    <input type="hidden" name="page" value="absensi">
                    <label class="mr-2">Kelas:</label>
                    <select name="kelas_id" class="form-control mr-3" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $id_kelas==$k['id']?'selected':'' ?>><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    
                    <label class="mr-2">Tanggal:</label>
                    <input type="date" name="tanggal" class="form-control mr-3" value="<?= $tgl ?>">
                    
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </form>
            </div>
        </div>
        
        <?php if($id_kelas): ?>
        <div class="row">
            
            <div class="col-md-6">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-edit"></i> Form Input/Edit Absensi</h3>
                    </div>
                    <form action="modules/absensi/proses.php" method="post">
                        <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">
                        <input type="hidden" name="tanggal" value="<?= $tgl ?>">
                        
                        <div class="card-body p-0 table-responsive" style="height: 500px;">
                            <table class="table table-sm table-head-fixed">
                                <thead>
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Pilih Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($siswa as $s): 
                                        $st = $data_absen[$s['id']] ?? 'H'; // Default Hadir
                                    ?>
                                    <tr>
                                        <td><?= $s['nama_lengkap'] ?>
                                            <input type="hidden" name="id_siswa[]" value="<?= $s['id'] ?>">
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                <label class="btn btn-xs btn-outline-success <?= $st=='H'?'active':'' ?>">
                                                    <input type="radio" name="ket-<?= $s['id'] ?>" value="H" <?= $st=='H'?'checked':'' ?>> H
                                                </label>
                                                <label class="btn btn-xs btn-outline-warning <?= $st=='S'?'active':'' ?>">
                                                    <input type="radio" name="ket-<?= $s['id'] ?>" value="S" <?= $st=='S'?'checked':'' ?>> S
                                                </label>
                                                <label class="btn btn-xs btn-outline-info <?= $st=='I'?'active':'' ?>">
                                                    <input type="radio" name="ket-<?= $s['id'] ?>" value="I" <?= $st=='I'?'checked':'' ?>> I
                                                </label>
                                                <label class="btn btn-xs btn-outline-danger <?= $st=='A'?'active':'' ?>">
                                                    <input type="radio" name="ket-<?= $s['id'] ?>" value="A" <?= $st=='A'?'checked':'' ?>> A
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="simpan_absensi" class="btn btn-warning btn-block font-weight-bold">
                                <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-check-circle"></i> Data Tersimpan (<?= date('d-m-Y', strtotime($tgl)) ?>)</h3>
                    </div>
                    <div class="card-body p-0 table-responsive" style="height: 500px;">
                        <table class="table table-sm table-striped table-head-fixed">
                            <thead>
                                <tr>
                                    <th style="width: 10px">No</th>
                                    <th>Nama Siswa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Kita loop ulang variabel $siswa, tapi kali ini cuma buat nampilin teks
                                $no=1; 
                                foreach($siswa as $s): 
                                    $st = $data_absen[$s['id']] ?? null;
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $s['nama_lengkap'] ?></td>
                                    <td>
                                        <?php if($st == 'H'): ?>
                                            <span class="badge badge-success">Hadir</span>
                                        <?php elseif($st == 'S'): ?>
                                            <span class="badge badge-warning">Sakit</span>
                                        <?php elseif($st == 'I'): ?>
                                            <span class="badge badge-info">Izin</span>
                                        <?php elseif($st == 'A'): ?>
                                            <span class="badge badge-danger">Alpa</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Belum Diabsen</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div>
</section>