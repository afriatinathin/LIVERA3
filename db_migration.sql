-- Jalankan di phpMyAdmin (database: livera)

-- Tambah kolom role jika belum ada
ALTER TABLE users ADD COLUMN role VARCHAR(20) NULL AFTER password;

-- (Opsional) set role default untuk data yang sudah ada
UPDATE users SET role = 'pelanggan' WHERE role IS NULL OR role = '';
