<?php
include '../../config/koneksi.php';

if(isset($_POST['simpan'])) {
    $kls = $_POST['id_kelas'];
    $mapel = $_POST['id_mapel'];
    $guru = $_POST['id_guru'];
    $hari = $_POST['hari'];
    $jam = $_POST['id_jam'];
    $ruang = $_POST['ruangan'];

    // Validasi sederhana: Cek apakah guru tsb sudah mengajar di jam & hari yang sama (Bisa dikembangkan lagi)
    $cek = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE id_guru='$guru' AND hari='$hari' AND id_jam='$jam'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Guru ini sedang mengajar di kelas lain pada jam tersebut!'); window.history.back();</script>";
        exit;
    }

    $query = "INSERT INTO jadwal (id_kelas, id_mapel, id_guru, hari, id_jam, ruangan) VALUES ('$kls', '$mapel', '$guru', '$hari', '$jam', '$ruang')";
    
    if(mysqli_query($koneksi, $query)){
        header("Location: ../../main.php?page=jadwal&kelas_id=$kls");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }

} elseif($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM jadwal WHERE id='$id'");
    header("Location: ../../main.php?page=jadwal");
}
?>