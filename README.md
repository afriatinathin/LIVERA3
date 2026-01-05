# LIVERA3 (PHP)

## 1) Konfigurasi Database
- Buat database bernama: `livera`
- Pastikan tabel `users` dan `transaksi` sudah ada.
- File koneksi: `koneksi.php` (ubah user/password MySQL sesuai environment).

## 2) Migrasi (agar login bisa cek role)
Jalankan file `db_migration.sql` di phpMyAdmin pada database `livera`.

## 3) Jalankan Lokal
Jika pakai XAMPP:
1. Taruh folder ini ke `htdocs/LIVERA3`
2. Nyalakan Apache + MySQL
3. Buka: `http://localhost/LIVERA3/index.php`

## 4) Push ke GitHub
GitHub **Pages tidak bisa menjalankan PHP** (Pages hanya untuk static HTML/CSS/JS).
Tapi kamu tetap bisa "hosting code" di GitHub (repository), lalu deploy ke hosting PHP.

### Upload ke GitHub (repo)
```bash
git init
git add .
git commit -m "init LIVERA3"
git branch -M main
git remote add origin <URL_REPO_KAMU>
git push -u origin main
```

### Deploy PHP (pilih salah satu)
- Shared hosting + cPanel (paling mudah)
- Render.com (Web Service + Docker / PHP)
- Railway / VPS

> Jika kamu mau, bilang kamu pakai hosting apa (cPanel / Render / Railway), nanti aku buatin langkah deploy-nya.
