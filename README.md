# Sistem Pengelolaan Inventaris Barang (PHP OOP)

Proyek ini adalah implementasi sistem manajemen inventaris barang sederhana berbasis **Object-Oriented Programming (OOP)** menggunakan bahasa pemrograman **PHP**. Sistem ini memanfaatkan PHP `$_SESSION` untuk penyimpanan data sementara tanpa memerlukan konfigurasi *database* eksternal.

---

## 📋 Fitur Utama

* **Validasi Input Otomatis:** Memastikan data wajib terisi dan mencegah input angka negatif pada stok maupun harga.
* **Perhitungan Biaya Perawatan Dinamis:** Menghitung estimasi biaya penyusutan/perawatan secara otomatis berdasarkan kategori barang (`Elektronik`, `Furnitur`, `ATK`, dan lainnya).
* **Deteksi Status Stok:** Melabeli status ketersediaan barang secara otomatis (`Habis`, `Stok Menipis`, atau `Tersedia`).
* **Kalkulasi Total Aset:** Menghitung akumulasi nilai seluruh aset barang yang terdaftar.
* **Penyimpanan Berbasis Session:** Data tetap tersimpan selama sesi *browser* aktif dan dilengkapi fitur *reset* data.
* **Keamanan Dasar (XSS Prevention):** Menggunakan fungsi `htmlspecialchars()` untuk mengamankan input teks.

---

## 🏗️ Struktur Kelas & Method (`Inventaris`)

Kelas `Inventaris` menerapkan konsep **Encapsulation** dengan menyimpan daftar barang pada properti `private $daftarBarang`.

| Method | Parameter | Deskripsi |
| :--- | :--- | :--- |
| `__construct()` | - | Menginisialisasi data dari `$_SESSION['inventaris']` jika sudah tersedia. |
| `tambahBarang()` | `$kode`, `$nama`, `$kategori`, `$stok`, `$harga` | Memvalidasi input, menghitung subtotal & biaya perawatan, lalu menyimpan barang ke dalam sesi. |
| `cekStatusStok()` | `$stok` | Mengembalikan status stok: `"Habis"` ($0$), `"Stok Menipis"` ($1 - 5$), atau `"Tersedia"` ($> 5$). |
| `getDaftarBarang()` | - | Mengambil seluruh daftar barang yang tersimpan dalam bentuk *array* (*Getter*). |
| `hitungTotalAset()` | - | Menjumlahkan seluruh `subtotal` untuk mendapatkan total nilai aset keseluruhan. |
| `hapusSemua()` | - | Mengosongkan properti `$daftarBarang` dan menghapus data sesi `$_SESSION['inventaris']`. |

---

## ⚙️ Logika Perhitungan

1. **Subtotal Nilai Barang:**
   $$\text{Subtotal} = \text{Stok} \times \text{Harga Satuan}$$

2. **Persentase Biaya Perawatan per Kategori:**
   * **Elektronik:** $5\%$ ($0.05$) dari Subtotal
   * **Furnitur:** $2\%$ ($0.02$) dari Subtotal
   * **ATK:** $1\%$ ($0.01$) dari Subtotal
   * **Kategori Lainnya:** $3\%$ ($0.03$) dari Subtotal

---

## 🚀 Cara Penggunaan

Pastikan Anda selalu memanggil `session_start()` di bagian paling atas file PHP sebelum menginstansiasi kelas `Inventaris`.

```php
<?php
session_start();
require_once 'Inventaris.php';

// Inisialisasi objek
$inventaris = new Inventaris();

// 1. Menambahkan barang baru
$hasil = $inventaris->tambahBarang('BRG-001', 'Laptop Asus', 'Elektronik', 4, 8500000);
echo $hasil['pesan'] . "<br>";

// 2. Menampilkan daftar barang
$daftar = $inventaris->getDaftarBarang();
print_r($daftar);

// 3. Menghitung total nilai aset
$totalAset = $inventaris->hitungTotalAset();
echo "Total Nilai Aset: Rp " . number_format($totalAset, 0, ',', '.');

// 4. Menghapus semua data (Opsional)
// $inventaris->hapusSemua();
?>
```

---

## 💻 Persyaratan Sistem

* **PHP** versi 7.0 atau yang lebih baru.
* Web Server lokal (seperti XAMPP, Laragon, MAMP, atau PHP Built-in Server).