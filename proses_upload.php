<?php
session_start();
// Panggil koneksi database (karena file ini ada di root, path-nya langsung ke Config)
require_once 'Config/Database.php';

// Cek apakah ada data yang dikirim dari form
if (isset($_POST['id_transaksi'])) {
    $id_transaksi = $_POST['id_transaksi'];
    
    // 1. Ambil Data File Gambar
    $nama_file = $_FILES['bukti']['name'];
    $ukuran_file = $_FILES['bukti']['size'];
    $tmp_file = $_FILES['bukti']['tmp_name'];
    $error = $_FILES['bukti']['error'];

    // 2. Cek apakah ada gambar yang diupload
    if ($error === 4) {
        echo "<script>alert('Pilih gambar bukti pembayaran terlebih dahulu!'); window.history.back();</script>";
        exit;
    }

    // 3. Cek Ekstensi File (Harus Gambar)
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi_file = explode('.', $nama_file);
    $ekstensi_file = strtolower(end($ekstensi_file));

    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        echo "<script>alert('Yang anda upload bukan gambar!'); window.history.back();</script>";
        exit;
    }

    // 4. Generate Nama File Baru (Biar tidak bentrok)
    // Contoh: BUKTI-15-65a8b.jpg (BUKTI-[ID_TRANSAKSI]-[RANDOM].jpg)
    $nama_baru = "BUKTI-" . $id_transaksi . "-" . uniqid() . "." . $ekstensi_file;
    
    // 5. Tentukan Folder Tujuan
    // Pastikan folder ini sudah kamu buat: assets/img/bukti/
    $tujuan = "assets/img/bukti/" . $nama_baru;

    // 6. Proses Upload & Update Database
    if (move_uploaded_file($tmp_file, $tujuan)) {
        
        // Update kolom 'bukti_pembayaran' dan ubah status jadi 'Menunggu Konfirmasi'
        $query = "UPDATE tb_transaksi SET 
                  bukti_pembayaran = '$nama_baru', 
                  status_order = 'Menunggu Konfirmasi' 
                  WHERE id_transaksi = '$id_transaksi'";
                  
        if (mysqli_query($connection, $query)) {
            echo "<script>
                    alert('Terima kasih! Bukti pembayaran berhasil dikirim. Tunggu konfirmasi admin ya.');
                    window.location = 'profile.php';
                  </script>";
        } else {
            echo "Gagal update database: " . mysqli_error($connection);
        }

    } else {
        echo "<script>alert('Gagal mengupload gambar. Pastikan folder assets/img/bukti/ sudah ada.'); window.history.back();</script>";
    }

} else {
    // Jika user coba buka file ini langsung tanpa lewat form
    header("Location: index2.php");
    exit;
}
?>