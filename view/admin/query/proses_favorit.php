<?php
session_start();
// Naik 3 tingkat untuk mencapai folder Config dari view/admin/query/
require_once '../../../Config/Database.php'; 

// Cek apakah parameter ID ada dan user sudah login
if (isset($_GET['id']) && isset($_SESSION['id_user'])) {
    $id_parfum = mysqli_real_escape_string($connection, $_GET['id']);
    $id_user = $_SESSION['id_user'];

    // Cek apakah produk ini sudah ada di daftar favorit user
    $query_cek = "SELECT * FROM tb_favorit WHERE id_user = '$id_user' AND id_parfum = '$id_parfum'";
    $result_cek = mysqli_query($connection, $query_cek);

    if (mysqli_num_rows($result_cek) > 0) {
        // Jika sudah ada, maka dihapus (Unlike)
        $query_aksi = "DELETE FROM tb_favorit WHERE id_user = '$id_user' AND id_parfum = '$id_parfum'";
        $status = 'removed';
    } else {
        // Jika belum ada, maka ditambah (Like)
        $query_aksi = "INSERT INTO tb_favorit (id_user, id_parfum) VALUES ('$id_user', '$id_parfum')";
        $status = 'added';
    }

    if (mysqli_query($connection, $query_aksi)) {
        echo json_encode(['status' => $status]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($connection)]);
    }
} else {
    echo json_encode(['status' => 'not_logged_in']);
}
?>