<?php
$query = "SELECT r.*, s.nama_lengkap, s.nis, k.nama_kelas, p.nama_poin, p.jenis, p.skor, g.nama_lengkap as pelapor 
          FROM riwayat_poin r 
          JOIN siswa s ON r.id_siswa = s.id 
          JOIN kelas k ON s.id_kelas = k.id 
          JOIN poin_kategori p ON r.id_poin = p.id
          LEFT JOIN guru g ON r.id_petugas = g.id
          ORDER BY r.tanggal DESC";
$data = mysqli_query($koneksi, $query);
?>
<div class="content-header"><h1 class="m-0">Riwayat Poin Siswa</h1></div>
<section class="content">
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr><th>Tgl</th><th>Siswa</th><th>Kasus</th><th>Skor</th><th>Keterangan</th><th>Pelapor</th></tr>
                </thead>
                <tbody>
                    <?php while($d = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                        <td><?= $d['nama_lengkap'] ?><br><small class="text-muted"><?= $d['nama_kelas'] ?></small></td>
                        <td><?= $d['nama_poin'] ?><br>
                            <span class="badge badge-<?= $d['jenis'] == 'Prestasi' ? 'success' : 'danger' ?>"><?= $d['jenis'] ?></span>
                        </td>
                        <td><b><?= $d['skor'] ?></b></td>
                        <td><?= $d['keterangan'] ?></td>
                        <td><?= $d['pelapor'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>