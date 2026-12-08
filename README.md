Website Pengaduan Sekolah
Aplikasi pengaduan sekolah berbasis web yang dibuat menggunakan PHP
Native, MySQL, PDO, dan Bootstrap 5. Aplikasi ini membantu siswa
menyampaikan laporan mengenai masalah atau kerusakan di lingkungan
sekolah, serta membantu petugas memproses pengaduan.
Fitur Utama
Siswa (Pelapor)
- Login ke aplikasi.
- Mengirim pengaduan dengan judul, kategori, isi, dan lokasi.
- Mengunggah foto pendukung pengaduan (opsional).
- Melihat daftar dan status pengaduan.
- Memantau perkembangan pengaduan.
Petugas
- Melihat pengaduan yang masuk.
- Menyetujui dan memproses pengaduan.
- Memperbarui status dan memberikan tanggapan.
- Melihat laporan pengaduan.
- Menambahkan akun siswa/pelapor.
Admin
- Melihat statistik pengaduan pada dashboard.
- Mengelola data siswa dan petugas.
- Mengelola kategori pengaduan.
- Mengelola data pengaduan.
- Mengakses laporan dan mengatur hak akses pengguna.
Teknologi
- PHP Native
- MySQL / MariaDB
- PDO
- Bootstrap 5
- Apache (XAMPP)
Persyaratan
- XAMPP atau server lokal sejenis.
- PHP dengan ekstensi PDO MySQL.
- MySQL atau MariaDB.
- Browser modern.
Cara Instalasi
1. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
2. Salin folder project ke:
   C:\xampp\htdocs\pengaduan_sekolah
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Buat database bernama db_pengaduan_sekolah.
5. Impor file SQL database project jika tersedia. Pastikan tabel dan
   kolom sesuai dengan query yang digunakan aplikasi.
6. Periksa file config.php. Sesuaikan host, nama database, username,
   dan password MySQL.
7. Pastikan folder uploads/ tersedia dan dapat ditulisi agar foto
   pengaduan bisa disimpan.
8. Buka aplikasi melalui browser: http://localhost/pengaduan_sekolah
Alur Pengaduan
1. Siswa login ke aplikasi.
2. Siswa mengisi formulir pengaduan dan dapat melampirkan foto.
3. Pengaduan tersimpan dengan status Pending.
4. Petugas memeriksa dan menyetujui pengaduan.
5. Petugas memproses pengaduan dan memperbarui statusnya.
6. Siswa memantau status dan tanggapan melalui akunnya.
7. Setelah ditangani, status diperbarui menjadi Selesai.
Status Pengaduan
  Status        Keterangan
  pending     Pengaduan baru dikirim dan menunggu pemeriksaan.
disetujui   Pengaduan telah disetujui untuk ditindaklanjuti.
diproses    Pengaduan sedang ditangani petugas.
selesai     Pengaduan telah selesai ditangani.
Struktur Folder (Gambaran Umum)
pengaduan_sekolah/
├── admin/          # Halaman dan fitur admin
├── petugas/        # Halaman dan fitur petugas
├── siswa/          # Halaman dan fitur siswa/pelapor
├── uploads/        # Foto lampiran pengaduan
├── config.php      # Koneksi database dan fungsi umum
├── login.php       # Halaman login
└── README.md       # Dokumentasi project
Struktur di atas merupakan gambaran umum. File lain dapat ditambahkan
sesuai kebutuhan aplikasi.
Keamanan
- Password disimpan menggunakan password_hash() dan diperiksa dengan
  password_verify().
- Query database menggunakan PDO prepared statements.
- Halaman dibatasi berdasarkan peran pengguna.
- Formulir yang mengubah data menggunakan perlindungan CSRF pada
  halaman terkait.
- Foto yang diunggah perlu divalidasi jenis dan ukurannya.
Catatan Pengembangan
- Jangan membagikan password akun atau konfigurasi database yang
  bersifat rahasia.
- Untuk penggunaan di server sekolah, sesuaikan konfigurasi database.
- Lakukan backup database secara berkala.
- Pastikan setiap akun memiliki peran dan hak akses yang sesuai.
Pengembang
Project ini dibuat sebagai project pembelajaran dan pengembangan
aplikasi web pada bidang Rekayasa Perangkat Lunak (RPL).