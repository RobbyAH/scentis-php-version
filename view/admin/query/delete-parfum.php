<?php
session_start();
include "../../../config/Database.php"; // Sesuaikan jika database di /config/

if (isset($_GET['id_parfum'])) {
    $id = mysqli_real_escape_string($connection, $_GET['id_parfum']);

    // Hapus data
    $query = "DELETE FROM tb_parfum WHERE id_parfum='$id'";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='../master-parfum.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
} else {
    header("Location: ../master-parfum.php");
}
?>