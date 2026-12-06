# SIPAS-Informatika

**Sistem Informasi Pengajuan dan Pengelolaan Surat Akademik Program Studi Informatika Universitas Tanjungpura.**

## Link Repository GitHub

https://github.com/AnggunSagita14/SIPAS-Informatika

## Deskripsi

SIPAS Informatika merupakan sistem informasi berbasis web yang dikembangkan untuk membantu proses pengelolaan surat akademik mahasiswa Program Studi Informatika Universitas Tanjungpura, mulai dari pencatatan pengajuan, verifikasi, penerbitan, hingga pemantauan status surat.

Sistem ini dikelola oleh Admin sebagai pihak yang bertanggung jawab dalam menginput data mahasiswa, mencatat pengajuan surat, memproses verifikasi, dan menerbitkan surat akademik. Mahasiswa dapat mengajukan surat secara langsung melalui pelayanan administrasi dan memantau perkembangan pengajuannya melalui fitur Jejak Surat menggunakan NIM tanpa perlu melakukan login.

## Fitur Sistem

### Admin
- Registrasi dan login Admin.
- Dashboard pengelolaan surat akademik.
- Pengelolaan data mahasiswa.
- Pengelolaan jenis surat.
- Pencatatan pengajuan surat mahasiswa.
- Verifikasi pengajuan surat.
- Pemberian status Perlu Perbaikan, Setujui Pengajuan, dan Tolak Pengajuan.
- Penerbitan surat akademik untuk pengajuan yang telah disetujui.
- Pengelolaan riwayat pengajuan.
- Pengelolaan riwayat surat terbit.

### Mahasiswa
- Mengajukan surat secara langsung melalui pelayanan administrasi kepada Admin.
- Melacak seluruh riwayat pengajuan surat menggunakan NIM tanpa perlu login.
- Melihat jenis surat, tanggal pengajuan, status pengajuan, dan catatan Admin.
- Melihat serta mengunduh surat yang telah diterbitkan melalui fitur Jejak Surat.

## Teknologi yang Digunakan
- PHP sebagai bahasa pemrograman backend.
- MySQL sebagai sistem manajemen basis data.
- HTML5 untuk membangun struktur halaman web.
- CSS3 untuk mengatur tampilan antarmuka.
- JavaScript untuk menambahkan interaksi pada halaman web.
- Bootstrap 5 sebagai framework CSS untuk membantu pembuatan tampilan responsif.
- Laragon sebagai lingkungan pengembangan server lokal.

## Progres Pengerjaan

1. **13/11/2026 – Tahap 1**  
   Melakukan identifikasi kebutuhan Sistem Informasi Pengajuan dan Pengelolaan Surat Akademik Program Studi Informatika Universitas Tanjungpura, meliputi proses pengajuan, verifikasi, penerbitan, dan pemantauan surat akademik.

2. **16/11/2026 – Tahap 1**  
   Menentukan alur kerja sistem dengan Admin sebagai pengelola data mahasiswa, pengajuan, verifikasi, dan penerbitan surat. Mahasiswa mengajukan surat secara langsung melalui pelayanan administrasi dan dapat memantau perkembangan pengajuan melalui fitur Jejak Surat tanpa perlu login.

3. **20/11/2026 – Tahap 1**  
   Melakukan perancangan dan implementasi awal database menggunakan MySQL, meliputi tabel pengguna, peran, jenis surat, pengajuan, riwayat verifikasi, dan surat terbit beserta relasi antartabel.

4. **20/11/2026 – Tahap 1**  
   Mengidentifikasi kebutuhan data dan fungsional sistem berdasarkan hak akses Admin dan Mahasiswa, meliputi pengelolaan data mahasiswa, jenis surat, pencatatan pengajuan, verifikasi, penerbitan surat, serta pemantauan status pengajuan melalui fitur Jejak Surat.

5. **21/11/2026 – Tahap 2**  
   Mengembangkan fitur registrasi dan login Admin serta menyesuaikan mekanisme autentikasi berdasarkan kebutuhan sistem. Admin memiliki akses untuk mengelola sistem, sedangkan mahasiswa tidak perlu membuat akun atau login untuk mengajukan dan memantau surat akademik.

6. **24/11/2026 – Tahap 2**  
   Mengembangkan halaman pengelolaan data pengajuan surat akademik pada sisi Admin, meliputi penampilan data pengajuan, informasi mahasiswa, jenis surat, tanggal pengajuan, dan status pengajuan.

7. **26/11/2026 – Tahap 2**  
   Mengembangkan fitur Jejak Surat agar mahasiswa dapat memantau perkembangan pengajuan tanpa harus login. Fitur ini memungkinkan mahasiswa melihat riwayat pengajuan berdasarkan identifikasi NIM.

8. **27/11/2026 – Tahap 2**  
   Melakukan penyesuaian pengelolaan akun dan hak akses pada database. Memperbaiki tampilan Data Mahasiswa agar hanya menampilkan data mahasiswa dan tidak memasukkan akun Administrator ke dalam daftar mahasiswa.

9. **04/12/2026 – Tahap Revisi**  
   Menyederhanakan fitur Jejak Surat dengan mengganti penggunaan Kode Surat dan Kode Akses menjadi pencarian menggunakan NIM saja. Sistem menampilkan seluruh pengajuan yang dimiliki mahasiswa berdasarkan NIM tersebut.

10. **04/12/2026 – Tahap Revisi**  
    Menyesuaikan proses pencatatan pengajuan surat oleh Admin dengan menghapus pembuatan Kode Surat dan Kode Akses. Selain itu, menyederhanakan notifikasi setelah pengajuan berhasil ditambahkan agar informasi yang ditampilkan lebih ringkas.

## Instalasi

1. Clone repository ini.
2. Simpan folder proyek di direktori `www` Laragon.
3. Buat database MySQL dengan nama `sipas_informatika`.
4. Import file `db_sipas_informatika.sql` ke database yang telah dibuat.
5. Sesuaikan konfigurasi database pada `config/database.php`.
6. Jalankan Apache dan MySQL melalui Laragon.
7. Buka sistem melalui browser:

   `http://localhost/SIPAS-Informatika/`
