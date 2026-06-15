<!-- cek apakah sudah login -->
 
<?php
session_start();

if ($_SESSION['status'] != "login") {
    header("location:../../index.php?pesan=notlogin");
} elseif ($_SESSION['role'] == 'staff') {
    header("location:../staff/");
}

include '../../config/Database.php';
$user = $_SESSION['username'];
$getUser = mysqli_query($connection, "SELECT * FROM tb_user WHERE username = '$user'");
$result = mysqli_fetch_array($getUser);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin | Scentis</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- DataTables -->
    <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">

    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <!-- AdminLTE Theme -->
    <link rel="stylesheet" href="../../assets/css/adminlte.min.css">

    <!-- ===============================
         SCENTIS CUSTOM CSS (WAJIB DI BAWAH)
         =============================== -->
    <link rel="stylesheet" href="../templates/admin/admin-header.css">
    <link rel="stylesheet" href="../templates/admin/admin-sidebar.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>

<body class="hold-transition sidebar-mini dark-mode">

    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark bg-secondary">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
    <li class="nav-item">
        <a href="../admin/" class="nav-link">Home</a>
    </li>
    <li class="nav-item">
        <a href="https://wa.me/6281316955455"
           class="nav-link"
           target="_blank"
           rel="noopener">
           Contact
        </a>
    </li>
</ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Notifications Dropdown Menu -->
               <li class="nav-item dropdown user-menu">
    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        <img src="../../assets/img/avatar04.png"
             class="user-image img-circle elevation-2"
             alt="User Image">
        <span class="d-none d-md-inline">
            <?= ucfirst($result['nama_user']); ?>
        </span>
    </a>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <li class="user-header bg-dark">
            <img src="../../assets/img/avatar04.png"
                 class="img-circle elevation-2"
                 alt="User Image">
            <p><?= ucfirst($result['nama_user']); ?></p>
        </li>

        <li class="user-footer">
            <a href="../logout.php"
               class="btn btn-danger btn-block">
               Sign out
            </a>
        </li>
    </ul>
</li>

            </ul>
        </nav>
        <!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE App -->
<script src="../../assets/js/adminlte.min.js"></script>

</body>
        <!-- /.navbar -->