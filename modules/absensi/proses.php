<?php
include '../../config/koneksi.php';

if(isset($_POST['simpan_absensi'])) {
    $tgl = $_POST['tanggal'];
    $kls = $_POST['id_kelas'];
    $siswas = $_POST['id_siswa']; // Ini array ID Siswa

    // Hapus absensi lama di tanggal & kelas yg sama (biar tidak duplikat)
    mysqli_query($koneksi, "DELETE FROM absensi WHERE tanggal='$tgl' AND id_kelas='$kls'");

    // Loop insert data baru
    foreach($siswas as $id_siswa) {
        $status = $_POST['ket-' . $id_siswa]; // Ambil nilai radio button
        mysqli_query($koneksi, "INSERT INTO absensi (id_siswa, id_kelas, tanggal, status) VALUES ('$id_siswa', '$kls', '$tgl', '$status')");
    }

    header("Location: ../../main.php?page=absensi&kelas_id=$kls&tanggal=$tgl");
}
?>