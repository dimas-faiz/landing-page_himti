# HIMTI UNDIRA CMS

Starter project PHP Native + Supabase REST API/Auth + PostgreSQL RLS.

## Instalasi
1. Ekstrak folder `himti-undira` ke `C:\laragon\www\`.
2. Pastikan Apache, PHP cURL, dan PHP mbstring aktif di Laragon.
3. Buka `config/credentials.php`, isi SUPABASE_URL dan SUPABASE_ANON_KEY.
4. Buat bucket Storage `himti-media` jika ingin menaruh gambar (upload gambar belum diaktifkan pada UI awal; gunakan URL gambar terlebih dahulu).
5. Buka `http://localhost/himti-undira/`.
6. Panel admin: `http://localhost/himti-undira/admin/`.

## Login admin
Buat user melalui Supabase Authentication terlebih dahulu. Setelah itu masukkan UID Auth ke tabel `public.admin_profiles` dengan `full_name`, `role`, `is_active=true` dan `division_id` bila role admin_divisi.

## Penting
- Jangan gunakan service_role/secret key pada PHP yang diakses publik atau browser.
- Login memakai Supabase Auth, query data memakai JWT user agar RLS berlaku.
- Tabel dan policy yang telah ada tidak perlu dibuat ulang.
- Admin panel menampilkan maksimal 100 record per modul.
- `admin_profiles` dikelola Super Admin; UUID pada form adalah UID yang sudah dibuat di Supabase Auth.
- Aspirasi hanya-baca pada versi awal. Status aspirasi dapat diperbarui melalui SQL/fitur lanjutan karena policy UPDATE saat ini hanya untuk admin organisasi.
- Pastikan kolom status memakai nilai `draft`, `published`, atau `archived` untuk konten; aspirasi memakai `baru`, `diproses`, `selesai`, atau `ditolak`.
- Untuk `division_members`, tabel sudah ada pada skema tetapi modul pengelola anggota divisi belum disertakan pada versi fondasi ini.
- Uji RLS menggunakan akun setiap role sebelum digunakan produksi.
