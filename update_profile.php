<?php
session_start();
require_once 'Config/Database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_user'];
    
    // 1. AMBIL DATA LAMA TERLEBIH DAHULU
    $query_lama = mysqli_query($connection, "SELECT * FROM tb_user WHERE id_user = '$id_user'");
    $data_lama = mysqli_fetch_assoc($query_lama);

    // 2. LOGIKA: JIKA INPUT KOSONG, GUNAKAN DATA LAMA
    $email = !empty($_POST['email']) 
             ? mysqli_real_escape_string($connection, $_POST['email']) 
             : $data_lama['email'];

    $no_telp = !empty($_POST['no_telp']) 
               ? mysqli_real_escape_string($connection, $_POST['no_telp']) 
               : $data_lama['no_telp'];

    $alamat = !empty($_POST['alamat']) 
              ? mysqli_real_escape_string($connection, $_POST['alamat']) 
              : ($data_lama['alamat'] ?? '');

    // TAMBAHKAN LOGIKA JENIS KELAMIN DI SINI
    $jk = !empty($_POST['jk']) 
          ? mysqli_real_escape_string($connection, $_POST['jk']) 
          : ($data_lama['jk'] ?? '');

    $gambar = $_FILES['gambar']['name'];
    $query_update = "";

    // Logika Upload Gambar
    if (!empty($gambar)) {
        $target_dir = "assets/img/profile/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $nama_file_baru = "profile_" . $id_user . "_" . time() . "." . $ext;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_dir . $nama_file_baru)) {
            if(!empty($data_lama['gambar']) && file_exists($target_dir . $data_lama['gambar'])){
                unlink($target_dir . $data_lama['gambar']);
            }
            // Tambahkan jk ke dalam query UPDATE
            $query_update = "UPDATE tb_user SET email='$email', no_telp='$no_telp', alamat='$alamat', jk='$jk', gambar='$nama_file_baru' WHERE id_user='$id_user'";
        }
    } else {
        // Tambahkan jk ke dalam query UPDATE
        $query_update = "UPDATE tb_user SET email='$email', no_telp='$no_telp', alamat='$alamat', jk='$jk' WHERE id_user='$id_user'";
    }

    if (mysqli_query($connection, $query_update)) {
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}