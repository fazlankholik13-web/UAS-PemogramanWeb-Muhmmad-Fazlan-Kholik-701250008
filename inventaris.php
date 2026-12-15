<?php

class Inventaris {
    // 1. Property dengan Encapsulation (private)
    private $daftarBarang = [];

    // Constructor untuk mengambil data dari session jika sudah ada
    public function __construct() {
        if (isset($_SESSION['inventaris'])) {
            $this->daftarBarang = $_SESSION['inventaris'];
        }
    }

    // 2. Method 1: Validasi & Tambah Barang (Input & Proses)
    public function tambahBarang($kode, $nama, $kategori, $stok, $harga) {
        // Proses Logika/Validasi 1 (if-else): Cek input kosong atau angka minus
        if (empty($kode) || empty($nama) || empty($kategori)) {
            return ["status" => false, "pesan" => "Kode, Nama, dan Kategori barang wajib diisi!"];
        }

        if ($stok < 0 || $harga <= 0) {
            return ["status" => false, "pesan" => "Stok tidak boleh minus dan Harga harus lebih dari 0!"];
        }

        // Proses Logika 2 (switch-case): Menentukan biaya perawatan/penyusutan per kategori
        $biayaPerawatan = 0;
        switch ($kategori) {
            case 'Elektronik':
                $biayaPerawatan = 0.05; // 5% dari harga
                break;
            case 'Furnitur':
                $biayaPerawatan = 0.02; // 2% dari harga
                break;
            case 'ATK':
                $biayaPerawatan = 0.01; // 1% dari harga
                break;
            default:
                $biayaPerawatan = 0.03; // 3% kategori lainnya
                break;
        }

        $totalHarga = $stok * $harga;
        $estimasiPerawatan = $totalHarga * $biayaPerawatan;

        // Simpan ke array property
        $this->daftarBarang[] = [
            'kode'      => htmlspecialchars($kode),
            'nama'      => htmlspecialchars($nama),
            'kategori'  => $kategori,
            'stok'      => (int)$stok,
            'harga'     => (float)$harga,
            'subtotal'  => $totalHarga,
            'perawatan' => $estimasiPerawatan,
            'status'    => $this->cekStatusStok($stok)
        ];

        // Simpan ke session
        $_SESSION['inventaris'] = $this->daftarBarang;

        return ["status" => true, "pesan" => "Barang berhasil ditambahkan ke inventaris!"];
    }

    // 3. Method 2: Cek Status Stok (Proses Logika 3 menggunakan if-elseif-else)
    public function cekStatusStok($stok) {
        if ($stok == 0) {
            return "Habis";
        } elseif ($stok <= 5) {
            return "Stok Menipis";
        } else {
            return "Tersedia";
        }
    }

    // 4. Method 3: Mengambil semua data barang (Getter)
    public function getDaftarBarang() {
        return $this->daftarBarang;
    }

    // 5. Method 4: Menghitung total keseluruhan nilai aset
    public function hitungTotalAset() {
        $total = 0;
        // Perulangan foreach
        foreach ($this->daftarBarang as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    // 6. Method 5: Reset/Hapus semua data
    public function hapusSemua() {
        $this->daftarBarang = [];
        unset($_SESSION['inventaris']);
    }
}
?>