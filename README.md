# 
# SIVEMAS (Sistem Informasi Verifikasi Kerjasama Media Massa)

**SIVEMAS** adalah platform tata kelola administrasi digital yang dikembangkan untuk menyederhanakan, mengamankan, dan mendokumentasikan seluruh rangkaian proses verifikasi faktual media massa di lingkungan **Pemerintah Provinsi Bengkulu**.

Sistem ini memastikan bahwa setiap media (Online, Cetak, maupun Elektronik) yang menjalin kerjasama telah memenuhi standar kualifikasi dokumen yang ditetapkan oleh **Bidang Hubungan Media dan TIK**.

---

## 📑 Daftar Isi
1. [Fitur Utama](#-fitur-utama)
2. [Arsitektur & Teknologi](#-arsitektur--teknologi)
3. [Alur Kerja Sistem](#-alur-kerja-sistem)
4. [Struktur Laporan PDF](#-struktur-laporan-pdf)
5. [Sistem Keamanan & Otoritas](#-sistem-keamanan--otoritas)
6. [Panduan Instalasi](#-panduan-instalasi)

---

## 🚀 Fitur Utama

* **Manajemen Kategori Media**: Pemisahan antarmuka verifikasi untuk media ONLINE, CETAK, dan ELEKTRONIK guna akurasi pendataan.
* **Progress Tracker**: Indikator real-time kelengkapan dokumen (Contoh: "Belum Lengkap 0/10") pada halaman indeks.
* **Assignment Tracking**: Sistem mencatat secara otomatis siapa verifikator yang bertanggung jawab atas suatu media.
* **Dynamic Signature**: Tanda tangan laporan PDF secara otomatis menyesuaikan dengan nama petugas yang melakukan verifikasi.
* **Export Formal PDF**: Generate laporan resmi siap cetak dengan layout profesional sesuai standar birokrasi.

## 🛠️ Arsitektur & Teknologi

Sistem ini dibangun dengan teknologi modern untuk menjamin performa dan skalabilitas:

* **Backend**: Laravel 10/11 (PHP 8.2+)
* **Frontend Interactivity**: Tailwind CSS & Alpine.js
* **Database**: MySQL (Relational Mapping untuk Media -> Dokumen -> Verifikator)
* **Document Generator**: [Laravel-DomPDF](https://github.com/barryvdh/laravel-dompdf)
* **UI Components**: SweetAlert2 (Notifikasi) & FontAwesome 6 (Icons)

## 🔄 Alur Kerja Sistem

1.  **Input Data**: Admin memasukkan data media massa ke dalam sistem.
2.  **Verifikasi**: Petugas verifikator mengecek fisik/softcopy dokumen dan melakukan validasi di sistem (pilihan "Ada" atau "Tidak").
3.  **Validasi Otomatis**: Sistem menghitung rasio kelengkapan dokumen.
4.  **Generasi Laporan**: Jika verifikasi selesai, laporan PDF dapat diunduh sebagai bukti fisik verifikasi faktual.

## 📄 Struktur Laporan PDF

Laporan yang dihasilkan melalui `ReportController@cetakLaporan` memiliki spesifikasi sebagai berikut:
* **Kop Surat**: Judul Lembar Ceklist & Identitas SIVEMAS.
* **Data Media**: Nama Media, URL/Link, dan Periode Kerjasama.
* **Tabel Verifikasi**: Daftar checklist dokumen persyaratan dengan simbol `✓` yang dirender menggunakan font *DejaVu Sans*.
* **Footer Tanda Tangan**: 
    * Lokasi & Tanggal (Format: Bengkulu, 23 Februari 2026).
    * Nama Terang Verifikator (Uppercase & Underline).
    * Unit Kerja: **Bidang Hubungan Media dan TIK**.

## 🔒 Sistem Keamanan & Otoritas

Keamanan data adalah prioritas utama. SIVEMAS menerapkan pengecekan berlapis:

* **Role Admin**: Memiliki otoritas penuh untuk melihat, memverifikasi, dan mencetak laporan semua media.
* **Role Verifikator**: Hanya diizinkan mencetak laporan PDF untuk media yang memang ia verifikasi sendiri.
* **URL Protection**: Jika seorang user mencoba mengakses ID laporan media lain secara manual melalui bar alamat browser, Controller akan mencegat permintaan tersebut dan mengembalikan user ke halaman sebelumnya disertai peringatan **SweetAlert2**.

## ⚙️ Panduan Instalasi

### Prasyarat
- PHP >= 8.1
- Composer
- Node.js & NPM

### Langkah-langkah
1.  **Clone & Install**
    ```bash
    git clone [https://github.com/username/sivemas.git](https://github.com/username/sivemas.git)
    cd sivemas
    composer install
    npm install
    ```
2.  **Environment Setup**
    Sesuaikan koneksi database di `.env`:
    ```env
    DB_DATABASE=sivemas_db
    DB_USERNAME=root
    DB_PASSWORD=
    ```
3.  **Migration & Key**
    ```bash
    php artisan key:generate
    php artisan migrate --seed
    ```
4.  **Run Server**
    ```bash
    php artisan serve
    ```

---
**SIVEMAS** - *Transparansi dan Akurasi Verifikasi Media Massa.*
© 2026 **Pemerintah Provinsi Bengkulu**.
