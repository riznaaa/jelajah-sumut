-- Jalankan SATU KALI pada database jelajah_sumut yang sudah digunakan.
-- Tidak menghapus data destinasi, pengajuan, atau akun masyarakat.
USE jelajah_sumut;

-- Longgarkan enum sementara agar seluruh role lama bisa dikonversi.
ALTER TABLE users MODIFY role ENUM('user','government','superadmin','admin') NOT NULL DEFAULT 'user';

-- Kedua akun administrator menggunakan role dan hak akses yang sama.
UPDATE users SET role='admin', name='Administrator' WHERE email='admin@gmail.com';
UPDATE users SET role='admin', name='Administrator Dinas Pariwisata' WHERE email='dinas@gmail.com';
UPDATE users SET role='admin' WHERE role IN ('government','superadmin');

-- Buat akun yang belum ada; akun Dinas tidak perlu mendaftar melalui website.
INSERT INTO users (name,email,password,role)
SELECT 'Administrator','admin@gmail.com','$2y$12$RNXFhPzuUXhlcrmmrmFb0.pODEtbJTW77UfLNg.kIdwee2kF/Dque','admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@gmail.com');

INSERT INTO users (name,email,password,role)
SELECT 'Administrator Dinas Pariwisata','dinas@gmail.comt','$2y$12$RNXFhPzuUXhlcrmmrmFb0.pODEtbJTW77UfLNg.kIdwee2kF/Dque','admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='dinas@gmail.com');

-- Setelah konversi, database hanya mengenal dua role: user dan admin.
ALTER TABLE users MODIFY role ENUM('user','admin') NOT NULL DEFAULT 'user';
