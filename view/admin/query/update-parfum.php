<?php
session_start();
include "../../../config/Database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php');
    exit;
}

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_parfum = (int) $_POST['id_parfum'];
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
    $harga_jual = (int) $_POST['harga_jual'];
    $stok = (int) $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($connection, $_POST['deskripsi']);

    $query = "UPDATE tb_parfum SET 
                kode_produk='$kode_produk', 
                nama_parfum='$nama_parfum', 
                brand='$brand', 
                kategori='$kategori', 
                aroma='$aroma', 
                concentration='$concentration',
                longevity='$longevity',
                sillage='$sillage',
                gender='$gender',
                best_season='$best_season',
                volume=$volume, 
                harga_jual=$harga_jual, 
                stok=$stok,
                deskripsi='$deskripsi'
              WHERE id_parfum=$id_parfum";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location.href='../master-parfum.php';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}

// AMBIL DATA LAMA
$id_edit = $_GET['id_parfum'];
$get_data = mysqli_query($connection, "SELECT * FROM tb_parfum WHERE id_parfum='$id_edit'");
$d = mysqli_fetch_array($get_data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Parfum</title>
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
        <h2>Update Data Parfum</h2>
        <form action="" method="POST">
            <input type="hidden" name="id_parfum" value="<?= $d['id_parfum']; ?>">

            <div class="form-row">
                <div class="form-group"><label>Kode Produk</label><input type="text" name="kode_produk" value="<?= $d['kode_produk']; ?>" required></div>
                <div class="form-group"><label>Brand</label><input type="text" name="brand" value="<?= $d['brand']; ?>"></div>
            </div>

            <div class="form-group"><label>Nama Parfum</label><input type="text" name="nama_parfum" value="<?= $d['nama_parfum']; ?>" required></div>

            <div class="form-row">
                <div class="form-group"><label>Kategori</label>
                    <select name="kategori">
                        <option value="Fresh" <?= $d['kategori'] == 'Fresh' ? 'selected' : ''; ?>>Fresh</option>
                        <option value="Woody" <?= $d['kategori'] == 'Woody' ? 'selected' : ''; ?>>Woody</option>
                        <option value="Floral" <?= $d['kategori'] == 'Floral' ? 'selected' : ''; ?>>Floral</option>
                        <option value="Oriental" <?= $d['kategori'] == 'Oriental' ? 'selected' : ''; ?>>Oriental</option>
                    </select>
                </div>
                <div class="form-group"><label>Gender</label>
                    <select name="gender">
                        <option value="Unisex" <?= $d['gender'] == 'Unisex' ? 'selected' : ''; ?>>Unisex</option>
                        <option value="Male" <?= $d['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?= $d['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
            </div>

            <div class="form-group"><label>Aroma Utama</label><input type="text" name="aroma" value="<?= $d['aroma']; ?>"></div>

            <div class="form-row">
                <div class="form-group"><label>Konsentrasi</label>
                    <select name="concentration">
                        <option value="Eau de Parfum" <?= $d['concentration'] == 'Eau de Parfum' ? 'selected' : ''; ?>>Eau de Parfum</option>
                        <option value="Extrait de Parfum" <?= $d['concentration'] == 'Extrait de Parfum' ? 'selected' : ''; ?>>Extrait de Parfum</option>
                        <option value="Eau de Toilette" <?= $d['concentration'] == 'Eau de Toilette' ? 'selected' : ''; ?>>Eau de Toilette</option>
                        <option value="Cologne" <?= $d['concentration'] == 'Cologne' ? 'selected' : ''; ?>>Cologne</option>
                    </select>
                </div>
                <div class="form-group"><label>Ketahanan</label><input type="text" name="longevity" value="<?= $d['longevity']; ?>"></div>
            </div>

            <div class="form-row">
                <div class="form-group"><label>Jejak Aroma (Sillage)</label>
                    <select name="sillage">
                        <option value="Intimate" <?= $d['sillage'] == 'Intimate' ? 'selected' : ''; ?>>Intimate</option>
                        <option value="Moderate" <?= $d['sillage'] == 'Moderate' ? 'selected' : ''; ?>>Moderate</option>
                        <option value="Strong" <?= $d['sillage'] == 'Strong' ? 'selected' : ''; ?>>Strong</option>
                        <option value="Enormous" <?= $d['sillage'] == 'Enormous' ? 'selected' : ''; ?>>Enormous</option>
                    </select>
                </div>
                <div class="form-group"><label>Musim Terbaik</label>
                    <select name="best_season">
                        <option value="All Season" <?= $d['best_season'] == 'All Season' ? 'selected' : ''; ?>>All Season</option>
                        <option value="Summer" <?= $d['best_season'] == 'Summer' ? 'selected' : ''; ?>>Summer</option>
                        <option value="Winter" <?= $d['best_season'] == 'Winter' ? 'selected' : ''; ?>>Winter</option>
                        <option value="Spring" <?= $d['best_season'] == 'Spring' ? 'selected' : ''; ?>>Spring</option>
                        <option value="Night" <?= $d['best_season'] == 'Night' ? 'selected' : ''; ?>>Night Out</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group"><label>Volume (ml)</label><input type="number" name="volume" value="<?= $d['volume']; ?>"></div>
                <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?= $d['stok']; ?>"></div>
            </div>

            <div class="form-group"><label>Harga Jual</label><input type="number" name="harga_jual" value="<?= $d['harga_jual']; ?>"></div>
            <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3"><?= $d['deskripsi']; ?></textarea></div>

            <button type="submit" class="btn">Update Produk</button>
            <a href="../master-parfum.php" class="btn-back">Kembali ke Master Data</a>
        </form>
    </div>
</body>
</html>