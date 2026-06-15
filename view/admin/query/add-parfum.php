<?php
session_start();
// Sesuaikan path include Database.php jika perlu
include "../../../config/Database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_produk = mysqli_real_escape_string($connection, $_POST['kode_produk']);
    $nama_parfum = mysqli_real_escape_string($connection, $_POST['nama_parfum']);
    $brand = mysqli_real_escape_string($connection, $_POST['brand']);
    $kategori = mysqli_real_escape_string($connection, $_POST['kategori']);
    $aroma = mysqli_real_escape_string($connection, $_POST['aroma']);
    
    // --- INPUTAN BARU ---
    $concentration = mysqli_real_escape_string($connection, $_POST['concentration']);
    $longevity = mysqli_real_escape_string($connection, $_POST['longevity']);
    $sillage = mysqli_real_escape_string($connection, $_POST['sillage']);
    $gender = mysqli_real_escape_string($connection, $_POST['gender']);
    $best_season = mysqli_real_escape_string($connection, $_POST['best_season']);
    // --------------------

    $volume = (int) $_POST['volume'];
    $harga_modal = (int) $_POST['harga_modal'];
    $harga_jual = (int) $_POST['harga_jual'];
    $stok = (int) $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($connection, $_POST['deskripsi']);

    // --- LOGIKA UPLOAD GAMBAR ---
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $target_dir = "../../../assets/img/parfum/";

    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    if (!empty($gambar)) {
        $nama_file_baru = time() . "_" . $gambar;
        if (move_uploaded_file($tmp_name, $target_dir . $nama_file_baru)) {
            $gambar_db = $nama_file_baru;
        } else {
            $gambar_db = "default.png";
        }
    } else {
        $gambar_db = "default.png";
    }

    // QUERY INSERT DIPERBARUI
    $query = "INSERT INTO tb_parfum (kode_produk, nama_parfum, brand, kategori, aroma, concentration, longevity, sillage, gender, best_season, volume, harga_modal, harga_jual, stok, deskripsi, gambar) 
              VALUES ('$kode_produk', '$nama_parfum', '$brand', '$kategori', '$aroma', '$concentration', '$longevity', '$sillage', '$gender', '$best_season', $volume, $harga_modal, $harga_jual, $stok, '$deskripsi', '$gambar_db')";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Produk Berhasil Ditambahkan!'); window.location='../master-parfum.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Parfum</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #0a1128; color: #eeeeee; padding: 20px; }
        .form-card { background-color: #141E61; max-width: 700px; margin: auto; padding: 30px; border-radius: 15px; border: 1px solid #2c3e5f; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); }
        h2 { color: #f39c12; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #f39c12; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #2c3e5f; background-color: #0a1128; color: #fff; outline: none; }
        input:focus, select:focus, textarea:focus { border-color: #f39c12; }
        .btn { background-color: #f39c12; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 10px; transition:0.3s; }
        .btn:hover { background-color: #e67e22; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-back { display: block; text-align: center; color: #bdc3c7; text-decoration: none; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Tambah Parfum</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group"><label>Kode Produk</label><input type="text" name="kode_produk" required></div>
                <div class="form-group"><label>Brand</label><input type="text" name="brand"></div>
            </div>
            
            <div class="form-group"><label>Nama Parfum</label><input type="text" name="nama_parfum" required></div>
            
            <div class="form-row">
                <div class="form-group"><label>Kategori</label>
                    <select name="kategori">
                        <option value="Fresh">Fresh</option>
                        <option value="Woody">Woody</option>
                        <option value="Floral">Floral</option>
                        <option value="Oriental">Oriental</option>
                    </select>
                </div>
                <div class="form-group"><label>Gender</label>
                    <select name="gender">
                        <option value="Unisex">Unisex</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
            </div>

            <div class="form-group"><label>Aroma Utama</label><input type="text" name="aroma" placeholder="Contoh: Vanilla, Rose, Oud"></div>

            <div class="form-row">
                <div class="form-group"><label>Konsentrasi</label>
                    <select name="concentration">
                        <option value="Eau de Parfum">Eau de Parfum</option>
                        <option value="Extrait de Parfum">Extrait de Parfum</option>
                        <option value="Eau de Toilette">Eau de Toilette</option>
                        <option value="Cologne">Cologne</option>
                    </select>
                </div>
                <div class="form-group"><label>Ketahanan</label><input type="text" name="longevity" placeholder="Contoh: 6-8 Jam"></div>
            </div>

            <div class="form-row">
                <div class="form-group"><label>Jejak Aroma (Sillage)</label>
                    <select name="sillage">
                        <option value="Intimate">Intimate</option>
                        <option value="Moderate">Moderate</option>
                        <option value="Strong">Strong</option>
                        <option value="Enormous">Enormous</option>
                    </select>
                </div>
                <div class="form-group"><label>Musim Terbaik</label>
                    <select name="best_season">
                        <option value="All Season">All Season</option>
                        <option value="Summer">Summer</option>
                        <option value="Winter">Winter</option>
                        <option value="Spring">Spring</option>
                        <option value="Night">Night Out</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group"><label>Volume (ml)</label><input type="number" name="volume"></div>
                <div class="form-group"><label>Stok</label><input type="number" name="stok"></div>
            </div>

            <div class="form-row">
                <div class="form-group"><label>Harga Modal</label><input type="number" name="harga_modal"></div>
                <div class="form-group"><label>Harga Jual</label><input type="number" name="harga_jual"></div>
            </div>

            <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3"></textarea></div>
            <div class="form-group"><label>Gambar Produk</label><input type="file" name="gambar" accept="image/*" style="border:none;"></div>
            
            <button type="submit" class="btn">Simpan Produk</button>
            <a href="../master-parfum.php" class="btn-back">Kembali ke Master Data</a>
        </form>
    </div>
</body>
</html>