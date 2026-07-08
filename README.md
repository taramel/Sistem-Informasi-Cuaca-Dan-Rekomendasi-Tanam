# SICUAT - Sistem Informasi Cuaca dan Rekomendasi Tanam

Aplikasi berbasis CodeIgniter 3 untuk pemantauan cuaca harian dan rekomendasi
komoditas tanam otomatis berbasis kesesuaian kondisi cuaca aktual dengan
syarat tumbuh ideal setiap tanaman.

## Fitur Utama

- **Autentikasi multi-role**: Admin, Penyuluh, Petani (dengan pendaftaran mandiri untuk petani)
- **Data Cuaca**: input harian (suhu, kelembapan, curah hujan, kondisi langit, angin, UV) per wilayah
- **Engine Rekomendasi Tanam**: menghitung skor kesesuaian (0-100) tiap komoditas terhadap cuaca aktual secara otomatis setiap kali data cuaca disimpan, dengan pembobotan suhu 40%, curah hujan 35%, kelembapan 25%
- **Sinkronisasi Cuaca Otomatis via OpenWeather API**: ambil data cuaca aktual dengan satu klik, per wilayah atau seluruh wilayah sekaligus, tanpa input manual
- **Master Komoditas**: syarat tumbuh ideal (suhu, curah hujan, kelembapan, pH tanah, musim, sinar matahari) per tanaman
- **Manajemen Lahan**: petani dapat mencatat lahan, komoditas aktif, dan riwayat panen
- **Peringatan Cuaca Ekstrem**: notifikasi banjir, kekeringan, angin kencang, dll
- **Artikel Edukasi**: konten edukasi pertanian dan cuaca
- **Simulasi Rekomendasi**: perangkat analisis untuk menguji skenario cuaca hipotetis
- **Grafik Tren Cuaca**: visualisasi 30 hari terakhir menggunakan Chart.js
- **Manajemen Pengguna & Wilayah**: CRUD penuh untuk admin

## Teknologi

- PHP Native dengan framework CodeIgniter 3.1.13
- MySQL / MariaDB
- Bootstrap-free custom CSS (desain orisinal, tema agraria)
- Chart.js untuk visualisasi grafik

## Sinkronisasi Cuaca Otomatis (OpenWeather API)

SICUAT dapat mengambil data cuaca aktual secara otomatis dari OpenWeatherMap,
sebagai alternatif input manual.

### Konfigurasi API Key

1. Daftar gratis di [openweathermap.org](https://home.openweathermap.org/users/sign_up) (tidak perlu kartu kredit untuk free tier: 1.000 panggilan/hari)
2. Setelah login, buka menu **API keys**, copy key dengan nama "Default" (atau buat baru)
3. Buka file `application/config/openweather.php`, isi:
   ```php
   $config['openweather_api_key'] = 'isi_api_key_anda_di_sini';
   ```
4. **Catatan**: API key yang baru dibuat butuh waktu aktivasi hingga sekitar 2 jam sebelum bisa dipakai. Jika muncul error 401, tunggu beberapa saat lalu coba lagi.

### Cara Pakai

- **Sync per wilayah**: di halaman **Data Wilayah** atau **Data Cuaca**, klik tombol sync (ikon putar) pada wilayah yang dituju
- **Sync semua wilayah**: di halaman **Data Cuaca**, klik tombol "Sinkronisasi Semua Wilayah"
- Data yang diambil otomatis tersimpan untuk tanggal hari ini. Jika data hari ini untuk wilayah tersebut sudah ada, datanya akan diperbarui (bukan duplikat)
- Setelah sinkronisasi, rekomendasi tanam langsung dihitung ulang otomatis seperti input manual

### Syarat Wilayah

Wilayah yang ingin disinkronkan **harus memiliki koordinat latitude dan longitude** terisi (diatur lewat menu Edit Wilayah). Wilayah tanpa koordinat akan gagal disinkronkan dan dilaporkan pada pesan hasil.

### Keterbatasan

OpenWeather Current Weather API (tingkat gratis) memberikan kondisi cuaca **saat itu juga**, bukan ringkasan harian penuh seperti data BMKG resmi. Nilai suhu_min/suhu_max dan curah hujan merupakan pendekatan dari data real-time, bukan akumulasi 24 jam. Untuk data historis/forecast yang lebih akurat, OpenWeather menyediakan paket berbayar (One Call API 3.0).

## Cara Instalasi (XAMPP)

1. Pindahkan seluruh folder `sicuat` ke dalam `htdocs` XAMPP, sehingga path menjadi `htdocs/sicuat`.

2. Nyalakan Apache dan MySQL melalui XAMPP Control Panel.

3. Buat database melalui phpMyAdmin (`http://localhost/phpmyadmin`):
   - Buka tab **Import**
   - Pilih file `database/sicuat.sql`
   - Klik **Go**
   - Database `sicuat` beserta seluruh tabel dan data contoh akan otomatis terbuat

4. Cek konfigurasi koneksi database di `application/config/database.php` (default sudah sesuai untuk XAMPP standar: host `localhost`, user `root`, password kosong).

5. Buka browser dan akses:
   ```
   http://localhost/sicuat/
   ```

6. Login dengan akun contoh (password sama untuk semua akun di bawah):

   | Username     | Role        | Password      |
   |--------------|-------------|----------------|
   | admin        | Admin       | password123    |
   | penyuluh1    | Penyuluh    | password123    |
   | petani1      | Petani      | password123    |
   | petani2      | Petani      | password123    |

## Struktur Folder Penting

```
sicuat/
├── application/
│   ├── config/          konfigurasi database, route, autoload
│   ├── controllers/      logika tiap modul (Auth, Cuaca, Rekomendasi, dst)
│   ├── core/             MY_Controller (base controller role-based)
│   ├── helpers/          sicuat_helper.php (format tanggal, badge, dsb)
│   ├── libraries/        Rekomendasi_engine.php (otak sistem rekomendasi)
│   ├── models/           akses database tiap entitas
│   └── views/            seluruh tampilan, dikelompokkan per modul
├── assets/
│   ├── css/style.css     desain utama (tema agraria: hijau tanah, kuning gabah)
│   └── js/app.js         interaksi UI (dropdown, sidebar mobile, gauge animasi)
├── database/
│   └── sicuat.sql        skema database + data contoh
└── uploads/
    └── foto_profil/      folder upload foto profil pengguna
```

## Cara Kerja Engine Rekomendasi

Logika utama berada di `application/libraries/Rekomendasi_engine.php`.

Untuk setiap kombinasi data cuaca dan komoditas, sistem menghitung tiga skor
parameter menggunakan skema toleransi linier:

- Nilai yang berada **di dalam** rentang ideal komoditas mendapat skor 100
- Nilai yang berada **di luar** rentang menurun secara linier sesuai jarak dari batas ideal, mencapai skor 0 pada batas toleransi tertentu

Skor total adalah rata-rata tertimbang:
- Suhu: 40%
- Curah hujan: 35%
- Kelembapan: 25%

Kategori akhir:
- Skor ≥ 80: **Sangat Sesuai**
- Skor ≥ 60: **Sesuai**
- Skor ≥ 40: **Cukup Sesuai**
- Skor < 40: **Tidak Sesuai**

Rekomendasi dihitung ulang otomatis setiap kali data cuaca ditambah atau diubah.

## Catatan Pengembangan Lanjutan

Jika ingin mengintegrasikan data cuaca otomatis dari API eksternal (misalnya
BMKG atau OpenWeather), tambahkan kolom `sumber_data` pada tabel `data_cuaca`
sudah disiapkan dengan opsi `bmkg_api` dan `openweather_api`. Buat
controller/cron job terpisah yang memanggil API tersebut lalu menyimpan hasil
melalui `Cuaca_model->create()` dan memanggil ulang
`Rekomendasi_engine->rekomendasikan()` seperti pada `Cuaca::simpan()`.
