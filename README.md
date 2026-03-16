# SIVEMAS (Sistem Informasi Verifikasi Kerjasama Media Massa)

SIVEMAS adalah platform berbasis web yang dirancang untuk mengelola, memverifikasi, dan mendokumentasikan proses verifikasi faktual dokumen media massa (Online, Cetak, dan Elektronik) untuk kebutuhan kerjasama di lingkungan Pemerintah Provinsi/Kabupaten.

## 🚀 Fitur Utama

* **Dashboard Statistik**: Visualisasi data jumlah media yang terdaftar, sudah lengkap, dan belum lengkap.
* **Verifikasi Berbasis Tab**: Pengelompokan media berdasarkan kategori (ONLINE, CETAK, ELEKTRONIK) untuk memudahkan navigasi.
* **Keamanan Ketat (Access Control)**: 
    * Hanya **Admin** yang memiliki akses penuh ke seluruh sistem.
    * **Verifikator** hanya dapat mengakses dan mencetak laporan untuk media yang ditugaskan kepadanya.
* **Export PDF Otomatis**: Menghasilkan Lembar Ceklist Verifikasi Faktual secara otomatis dengan standar format bidang Hubungan Media.
* **Integrasi SweetAlert2**: Notifikasi modern untuk penanganan error akses dan konfirmasi tindakan.

## 🛠️ Arsitektur Teknologi

* **Framework**: Laravel 10/11
* **Frontend**: Tailwind CSS
* **PDF Engine**: [Laravel-DomPDF](https://github.com/barryvdh/laravel-dompdf) (Barryvdh)
* **Database**: MySQL / PostgreSQL
* **Icons**: FontAwesome 6

## 📂 Struktur Penting Laporan

Proses pembuatan laporan dikelola oleh komponen berikut:

1.  **Controller**: `app/Http/Controllers/ReportController.php`
    * Mengatur logika proteksi verifikator.
    * Menyediakan data dinamis untuk tanda tangan.
2.  **View PDF**: `resources/views/laporan/media.blade.php`
    * Template dokumen A4 dengan dukungan simbol khusus (checklist).
3.  **View Index**: `resources/views/admin/verifikasi/index.blade.php`
    * Antarmuka utama daftar media dengan tombol cetak yang diproteksi.

## ⚙️ Instalasi
1. Clone repositori ini:
   ```bash
   git clone [https://github.com/username/sivemas.git](https://github.com/username/sivemas.git)
