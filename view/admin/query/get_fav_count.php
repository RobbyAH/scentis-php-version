<?php
session_start();
require_once '../../../Config/Database.php';

if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    $query = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_favorit WHERE id_user = '$id_user'");
    $data = mysqli_fetch_assoc($query);
    echo $data['total'];
} else {
    echo "0";
}
?>