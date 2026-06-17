<div align="center">

<br/>

```
███████╗ ██████╗███████╗███╗   ██╗████████╗██╗███████╗
██╔════╝██╔════╝██╔════╝████╗  ██║╚══██╔══╝██║██╔════╝
███████╗██║     █████╗  ██╔██╗ ██║   ██║   ██║███████╗
╚════██║██║     ██╔══╝  ██║╚██╗██║   ██║   ██║╚════██║
███████║╚██████╗███████╗██║ ╚████║   ██║   ██║███████║
╚══════╝ ╚═════╝╚══════╝╚═╝  ╚═══╝   ╚═╝   ╚═╝╚══════╝
```

### ✨ _When Scent Becomes Identity_ ✨

<br/>

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![HTML5](https://img.shields.io/badge/HTML5-Structure-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![JavaScript](https://img.shields.io/badge/JavaScript-Logic-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)

<br/>

> 🌸 **SCENTIS** adalah platform e-commerce parfum premium yang lahir dari keyakinan bahwa setiap individu memiliki aroma khas yang merepresentasikan kepribadiannya.

<br/>

</div>

---

## 📋 Daftar Isi

- [✨ Tentang Proyek](#-tentang-proyek)
- [🎯 Fitur Utama](#-fitur-utama)
- [🗂️ Struktur Proyek](#️-struktur-proyek)
- [⚙️ Teknologi](#️-teknologi)
- [🚀 Cara Instalasi](#-cara-instalasi)
- [🗄️ Database](#️-database)
- [👤 Role Pengguna](#-role-pengguna)
- [📄 Halaman & Fitur](#-halaman--fitur)
- [📸 Tampilan Web](#-tampilan-web)
- [📞 Kontak](#-kontak)

---

## ✨ Tentang Proyek

**SCENTIS** adalah aplikasi web toko parfum online yang dibangun dengan PHP dan MySQL. Website ini dirancang dengan estetika **dark luxury** — menggabungkan nuansa biru tua elegan (`#050021`) dengan aksen emas (`#f39c12`) untuk menciptakan pengalaman belanja parfum yang mewah dan premium.

Proyek ini merupakan sistem e-commerce lengkap yang mencakup manajemen produk, keranjang belanja, sistem pembayaran, hingga panel admin yang komprehensif.

---

## 🎯 Fitur Utama

### 🛍️ Untuk Pelanggan

| Fitur                        | Deskripsi                                                   |
| ---------------------------- | ----------------------------------------------------------- |
| 🔍 **Pencarian Produk**      | Cari parfum secara real-time langsung dari navbar           |
| 🛒 **Keranjang Belanja**     | Tambah, kelola, dan update item di keranjang                |
| ❤️ **Wishlist / Favorit**    | Simpan produk favorit untuk dibeli nanti                    |
| 👗 **Filter Kategori**       | Saring produk berdasarkan Women's, Men's, atau Unisex       |
| 📦 **Detail Produk**         | Halaman detail lengkap dengan gambar, deskripsi, dan review |
| ⭐ **Rating & Ulasan**       | Beri penilaian dan ulasan setelah pembelian                 |
| 🧾 **Checkout & Pembayaran** | Proses checkout dengan upload bukti pembayaran              |
| 📊 **Riwayat Order**         | Lacak status pesanan dari pending hingga selesai            |
| 👤 **Manajemen Profil**      | Update data diri dan foto profil                            |
| 🔑 **Lupa Password**         | Reset password via OTP                                      |

### 🔧 Untuk Admin

| Fitur                        | Deskripsi                                 |
| ---------------------------- | ----------------------------------------- |
| 📊 **Dashboard**             | Overview statistik penjualan dan pengguna |
| 💎 **Master Parfum**         | Tambah, edit, dan hapus produk parfum     |
| 👥 **Data Member**           | Kelola semua akun pengguna                |
| 📋 **Transaksi**             | Pantau dan kelola semua transaksi         |
| ✅ **Konfirmasi Pembayaran** | Verifikasi pembayaran dari pelanggan      |

---

## 🗂️ Struktur Proyek

```
scentis5/
│
├── 📁 Config/
│   └── Database.php          # Konfigurasi koneksi database
│
├── 📁 assets/                # Gambar produk & aset statis
├── 📁 images/                # Logo, ikon, gambar umum
├── 📁 video/                 # Video background hero section
├── 📁 plugins/               # Plugin/library pihak ketiga
│
├── 📁 view/
│   ├── 📁 admin/             # Halaman panel admin
│   │   ├── index.php         # Dashboard admin
│   │   ├── master-parfum.php # Manajemen produk
│   │   ├── data_member.php   # Manajemen member
│   │   └── transaksi.php     # Manajemen transaksi
│   ├── 📁 templates/         # Template komponen (header, footer)
│   ├── cek_login.php         # Middleware cek sesi login
│   └── logout.php            # Proses logout
│
├── 📄 index.html             # Landing page statis
├── 📄 index2.php             # Halaman utama (beranda dinamis)
├── 📄 login.php              # Halaman login member
├── 📄 loginAdmin.php         # Halaman login admin
├── 📄 daftar.php             # Registrasi akun baru
├── 📄 products.php           # Daftar semua produk
├── 📄 detail_produk.php      # Detail produk
├── 📄 cart.php               # Keranjang belanja
├── 📄 favorit.php            # Daftar favorit
├── 📄 checkout.php           # Proses checkout
├── 📄 pembayaran.php         # Halaman pembayaran
├── 📄 order_success.php      # Konfirmasi pesanan berhasil
├── 📄 rating.php             # Form rating & ulasan
├── 📄 profile.php            # Halaman profil pengguna
├── 📄 lupa_password.php      # Lupa password
├── 📄 verifikasi_otp.php     # Verifikasi OTP
├── 📄 style.css              # CSS utama
└── 📄 db_parfum.sql          # File SQL database
```

---

## ⚙️ Teknologi

<div align="center">

| Layer        | Teknologi                         |
| ------------ | --------------------------------- |
| **Frontend** | HTML5, CSS3 (Vanilla), JavaScript |
| **Backend**  | PHP (Native / Procedural)         |
| **Database** | MySQL (via MySQLi)                |
| **Fonts**    | Google Fonts — Poppins, Roboto    |
| **Icons**    | Google Material Icons             |
| **Maps**     | Google Maps Embed API             |

</div>

---

## 🚀 Cara Instalasi

### Prasyarat

Pastikan kamu sudah menginstall:

- ✅ [XAMPP](https://www.apachefriends.org/) / [Laragon](https://laragon.org/) (PHP + MySQL + Apache)
- ✅ Web Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

**1. Clone atau Download Proyek**

```bash
# Jika menggunakan Git
git clone https://github.com/username/scentis.git

# Atau ekstrak file ZIP ke folder htdocs
```

**2. Pindahkan ke Direktori Server**

```
C:\xampp\htdocs\scentis5\
```

**3. Import Database**

```sql
-- Buka phpMyAdmin di browser: http://localhost/phpmyadmin
-- Buat database baru bernama: db_parfum
-- Import file: db_parfum.sql
```

**4. Konfigurasi Database**

Edit file `Config/Database.php`:

```php
$host = "localhost";
$user = "root";         // sesuaikan username MySQL
$pass = "";             // sesuaikan password MySQL
$db   = "db_parfum";
```

**5. Jalankan Aplikasi**

```
Buka browser dan akses: http://localhost/scentis5/index2.php
```

---

## 🗄️ Database

Nama database: **`db_parfum`**

| Tabel                 | Deskripsi                                                |
| --------------------- | -------------------------------------------------------- |
| `tb_parfum`           | Data produk parfum (nama, kategori, harga, stok, gambar) |
| `tb_user`             | Data akun pengguna (member & admin)                      |
| `tb_favorit`          | Daftar produk favorit per user                           |
| `tb_transaksi`        | Data transaksi / order pelanggan                         |
| `tb_detail_transaksi` | Detail item per transaksi                                |
| `tb_rating`           | Ulasan dan rating produk dari pelanggan                  |

---

## 👤 Role Pengguna

Sistem SCENTIS memiliki **2 level akses**:

### 👑 Admin

- Login via: `/loginAdmin.php`
- Akses penuh ke panel admin (`/view/admin/`)
- Dapat mengelola produk, member, dan transaksi

### 🛍️ Member

- Login via: `/login.php`
- Dapat berbelanja, menambahkan ke favorit, dan memberi ulasan
- Dapat mengelola profil dan melihat riwayat pesanan

---

## 📄 Halaman & Fitur

### 🏠 Beranda (`index2.php`)

- Hero section dengan **video background** parfum yang elegan
- Slider produk **Women's** dan **Men's** secara terpisah
- Fitur pencarian produk real-time
- Section **About Us** dengan filosofi brand
- Section **Contact** dengan peta Google Maps dan form pesan

### 🛒 Produk (`products.php`)

- Tampilkan semua koleksi parfum
- Filter berdasarkan kategori: Wanita, Pria, Unisex

### 📦 Detail Produk (`detail_produk.php`)

- Gambar produk, deskripsi lengkap
- Volume, kategori, harga, dan stok
- Tombol tambah ke keranjang & wishlist
- Sistem rating & review dari pembeli

### 💳 Checkout & Pembayaran

- Review item di keranjang
- Input data pengiriman
- Upload bukti transfer pembayaran
- Notifikasi status pesanan

### 👨‍💼 Admin Panel (`view/admin/`)

- Dashboard statistik
- CRUD produk parfum dengan upload gambar
- Manajemen data member
- Verifikasi & monitoring transaksi

---

## 📸 Tampilan Web

> 🎨 Desain mengusung tema **Dark Luxury** dengan palet:
>
> - 🔵 **Background**: `#050021` (Deep Navy)
> - 🔷 **Card/Header**: `#141E61` (Dark Blue)
> - ✨ **Aksen**: `#f39c12` (Golden Amber)
> - 🔤 **Teks**: `#EEEEEE` (Off White)

**Fitur Visual:**

- ✅ Video background hero section yang sinematik
- ✅ Navbar transparan yang berubah solid saat scroll
- ✅ Product card hover animation (lift up effect)
- ✅ Slider produk yang smooth & responsif
- ✅ Hamburger menu untuk tampilan mobile
- ✅ Glassmorphism pada dropdown dan modal
- ✅ Pulse animation pada badge keranjang
- ✅ Fully responsive (Desktop & Mobile)

---

---

<div align="center">

<br/>

**Made with ❤️ & ✨ for SCENTIS**

_"Setiap botol SCENTIS diciptakan untuk membangkitkan kenangan._
_Aroma bukan sekadar wewangian — tapi identitasmu."_

<br/>

⭐ **Jangan lupa beri bintang kalau project ini membantu!** ⭐

</div>
