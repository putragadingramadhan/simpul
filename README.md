# SIMPUL - Sistem Informasi Pengelolaan Sekretariat HMPS INFORMATIKA

Pengambilan studi kasus ini didasari oleh adanya sekre baru milik LK di kampus 2 termasuk untuk HMPS Informatika karena masih baru dan baru di pakai kurang dari 2 bulan alhasil manajemennya masih berantakan./
Mulai dari yang bingung di pegang oleh siapa, barang yang ada di dalam sekre milik siapa dan jadwal kebersihan yang masih belum jelas
Oleh karena itu saya memilike ide membuat web berbasis PHP untuk mengelola operasional kesekretariatan HMPS Informatika di sekretariat baru milik LK di Kampus 2. Proyek ini hadir untuk mengatasi kendala manajemen awal yang masih belum tertata, khususnya terkait:

- Kepemilikan dan pelacakan **kunci sekretariat** (yang hanya berjumlah 1 unit).
- Kejelasan **kepemilikan barang/inventaris** yang berada di dalam sekretariat.
- Penataan dan kejelasan **jadwal kebersihan / piket**.

## Struktur pada web ini

- 'config.php' - untuk menghubungkan ke database
- 'index.php' - Login page
- 'logout.php' - Agar user bisa kembali ke halaman utama
- 'pages-404.php' - Halaman error 404 | di fungsikan tampil ketika ada yang ingin masuk tanpa login
- 'user/' - Folder untuk role user yang memiliki isi ()
- 'admin/' - Folder untuk role admin yang memiliki isi ()
- 'superadmin/' - Folder untuk role superadmin yang memiliki isi ()
- 'assets/' - Menyimpan aset pada web ('css/', '/js', '/fonts', 'img')

## Fitur pada web ini antara lain

- Login
- Role : user, admin, superadmin
- Manajemen (inventaris, riwayat pemegang kunci, Jadwal piket) dan ganti sandi

## Cara menjalankan WEB SIMPUL

1. akses domain "manajemensekrehmpsinf.web.id"
2. Login dengan akun mahasiswa (nim@mhs.uinsaizu.ac.id)/
   misal :/
   254110601125@mhs.uinsaizu.ac.id (user)/
   244110601112@mhs.uinsaizu.ac.id (admin)/
   244110601007@mhs.uinsaizu.ac.id (superadmin)/
3. Sandi default '12345678' (dapat diganti di dashbord)
4. Akan di arahkan sesuai **Role**/
   _user_ hanya bisa melihat (anggota, sekre umum, bendahar umum),/
   _admin_ hanya bisa mengubah inventari milik dept-nya, bisa mengubah pemegang kunci setelah statusnya di kembalikan dan dapat memberikan saran tentang jadwal piket (co dan sub-co Dept),/
   _superadmin_ bisa mengubah keseluruhan data mulai dari jadwal piket, status kunci, dan merivisi jadwal piket (Ketum, Waketum)

## Struktur Database

1. Nama database = simpul
2. Daftar tabel/
   _Departemen_ = id*dept (int 11) PK, nama_dept(VARCHAR 100)/
   \_anggota* = nim (VARCHAR 25) PK, nama*anggota(VARCHAR 200), jabatan (enum) id_dept (FK)/
   \_user* = id*user (int 11)PK, nim (VARCHAR 25) FK, id_dept(int 11) FK, alamat_email(VARCHAR 120), pass (VARCHAR 255), role(enum)/
   \_inventaris* = id*barang (int 11), id_dept(int 11), nama_barang (VARCHAR 150), jumlah(int 11), satuan VARCHAR(30), kondisi (enum), keterangan (text)/
   \_kunci* = id*riwayat (int 11) PK, nim (VARCHAR 25) FK, waktu_ambil(datetime), waktu_kembali(datetime), status(enum)
   \_jadwal_piket* = id_jadwal (int 11) PK, id_dept(int 11) FK, nim(VARCHAR 25) FK, tanggal_piket (date), keterangan (text), kometar_admin(text)
