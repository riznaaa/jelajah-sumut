-- Jalankan sekali pada database jelajah_sumut yang sudah berisi data.
USE jelajah_sumut;
ALTER TABLE users MODIFY role ENUM('user','government','admin','superadmin') NOT NULL DEFAULT 'user';
UPDATE users SET role='superadmin', name='Superadmin' WHERE role='admin';
-- Akun Dinas yang sudah ada tetap ber-role government dan sekarang memperoleh akses panel operasional.
ALTER TABLE users MODIFY role ENUM('user','government','superadmin') NOT NULL DEFAULT 'user';
