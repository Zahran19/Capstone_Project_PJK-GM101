# SmartSeller AI - Frontend Sales Forecasting

SmartSeller AI adalah antarmuka web (Frontend) berbasis PHP dan JavaScript yang berfungsi sebagai dashboard analitik prediktif. Aplikasi ini menggunakan Machine Learning (Prophet) dan Gemini AI untuk memproyeksikan pendapatan penjualan, membaca tren pasar, dan menyediakan asisten AI untuk konsultasi bisnis.

## 🛠️ Teknologi yang Digunakan

* **HTML, CSS, JavaScript (Vanilla)**: Untuk kerangka, desain visual, dan logika interaksi.
* **PHP (Native)**: Digunakan untuk memisahkan komponen web (`header`, `footer`, `data`) agar kode lebih rapi.
* **Chart.js**: Untuk menampilkan grafik visualisasi data prediksi.
* **SweetAlert2**: Untuk menampilkan *popup* notifikasi yang interaktif.
* **Marked.js**: Untuk mengubah format *Markdown* dari AI menjadi teks HTML yang bisa dibaca.

## 📂 Struktur Folder & File

* `index.php` : Halaman utama dashboard yang menggabungkan semua komponen.
* `header.php` : Berisi tag `<head>`, *library* eksternal, CSS styling, dan navigasi atas.
* `footer.php` : Berisi kerangka bawah halaman dan semua logika JavaScript (Pemanggilan API, Rendering Chart, Chatbot).
* `data.php` : Berisi data *array* PHP untuk daftar kategori produk dan pengaturan tanggal.

## 🚀 Cara Menjalankan di Komputer Lokal (Localhost)

Karena project ini menggunakan PHP, kamu memerlukan *local web server* seperti **XAMPP**, **MAMP**, atau **Laragon**.

### Langkah-langkah:

1. **Install Web Server Lokal**
   Jika belum punya, unduh dan install [XAMPP](https://www.apachefriends.org/index.html).

2. **Pindahkan Folder Project**
   * Salin seluruh folder project ini.
   * Jika menggunakan XAMPP, paste folder tersebut ke dalam direktori `C:\xampp\htdocs\`.
   * *(Ubah nama folder menjadi `smartseller` agar lebih mudah diakses).*

3. **Jalankan Apache Server**
   Buka aplikasi XAMPP Control Panel, lalu klik tombol **Start** pada modul **Apache**.

4. **Akses Melalui Browser**
   Buka web browser kamu (Chrome, Edge, Safari, dll) dan masukkan URL berikut:
   `http://localhost/smartseller`

## 🔗 Konfigurasi API

Aplikasi antarmuka (frontend) ini sudah dikonfigurasi secara bawaan untuk terhubung langsung ke API Backend yang berjalan di *cloud server* (Railway). Oleh karena itu, kamu hanya perlu menjalankan file PHP-nya saja di lokal, dan data prediksi serta chatbot akan otomatis mengambil dari server *cloud* tersebut.

## 💡 Catatan Penting
* Pastikan koneksi internet komputermu aktif saat menjalankan aplikasi ini, karena aplikasi ini perlu memanggil API dari *cloud server* dan memuat *library* eksternal (seperti Chart.js dan SweetAlert) secara *online*.
* Jika grafik tidak muncul atau chatbot tidak merespon, buka **Inspect Element > Console** di browser kamu untuk melihat apakah ada kendala pada koneksi internet atau server API sedang mengalami *downtime*.