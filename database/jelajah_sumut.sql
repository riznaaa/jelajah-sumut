CREATE DATABASE IF NOT EXISTS jelajah_sumut CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jelajah_sumut;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS submissions; DROP TABLE IF EXISTS destinations; DROP TABLE IF EXISTS categories; DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(160) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, icon VARCHAR(80) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE destinations (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(180) NOT NULL, slug VARCHAR(220) NOT NULL UNIQUE,
 category_id INT NOT NULL, regency VARCHAR(120) NOT NULL, address VARCHAR(255), description TEXT NOT NULL,
 facilities TEXT, opening_hours VARCHAR(120), ticket_price VARCHAR(120), image_url TEXT, maps_url TEXT,
 status ENUM('approved','rejected') DEFAULT 'approved', featured TINYINT(1) DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(category_id) REFERENCES categories(id)
) ENGINE=InnoDB;
CREATE TABLE submissions (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, name VARCHAR(180) NOT NULL, slug VARCHAR(220) NOT NULL,
 category_id INT NOT NULL, regency VARCHAR(120) NOT NULL, address VARCHAR(255), description TEXT NOT NULL,
 opening_hours VARCHAR(120), ticket_price VARCHAR(120), image_url TEXT, maps_url TEXT,
 status ENUM('pending','approved','rejected') DEFAULT 'pending', admin_note TEXT,
 reviewed_by INT NULL, reviewed_at DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(category_id) REFERENCES categories(id)
) ENGINE=InnoDB;
INSERT INTO users(name,email,password,role) VALUES
('Administrator','admin@gmail.com','$2y$12$RNXFhPzuUXhlcrmmrmFb0.pODEtbJTW77UfLNg.kIdwee2kF/Dque','admin'),
('Administrator Dinas Pariwisata','dinas@gmail.com','$2y$12$RNXFhPzuUXhlcrmmrmFb0.pODEtbJTW77UfLNg.kIdwee2kF/Dque','admin'),
('User','user@gmail.com','$2y$12$RNXFhPzuUXhlcrmmrmFb0.pODEtbJTW77UfLNg.kIdwee2kF/Dque','user');
INSERT INTO categories(name,icon) VALUES
('Wisata Alam','bi-tree'),('Wisata Air','bi-water'),('Budaya & Sejarah','bi-bank'),('Kuliner','bi-cup-hot');
INSERT INTO destinations(name,slug,category_id,regency,address,description,facilities,opening_hours,ticket_price,image_url,maps_url,featured) VALUES
('Danau Toba','danau-toba',2,'Kabupaten Samosir','Pulau Samosir, Sumatera Utara','Danau vulkanik yang luas dengan panorama perbukitan dan budaya Batak. Danau Toba menjadi salah satu ikon pariwisata Sumatera Utara.','Area foto, penginapan, restoran, transportasi danau','Setiap hari','Bervariasi','https://images.unsplash.com/photo-1570789210967-2a7c3e9b6e0b?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Danau+Toba',1),
('Air Terjun Sipiso-piso','air-terjun-sipiso-piso',1,'Kabupaten Karo','Tongging, Merek, Kabupaten Karo','Air terjun tinggi yang jatuh dari tebing hijau dengan pemandangan menghadap kawasan Danau Toba.','Area pandang, area parkir, warung','08.00–17.00 WIB','Mulai Rp5.000','https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Air+Terjun+Sipiso+piso',1),
('Bukit Lawang','bukit-lawang',1,'Kabupaten Langkat','Bahorok, Kabupaten Langkat','Kawasan wisata alam di tepian Taman Nasional Gunung Leuser yang dikenal dengan hutan tropis dan ekowisata orangutan.','Penginapan, pemandu lokal, restoran, rafting','Setiap hari','Bervariasi','https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Bukit+Lawang',1),
('Gunung Sibayak','gunung-sibayak',1,'Kabupaten Karo','Berastagi, Kabupaten Karo','Gunung berapi yang populer untuk pendakian dan menikmati panorama matahari terbit dari kawasan Berastagi.','Jalur pendakian, pemandu lokal, area parkir','Setiap hari, menyesuaikan kondisi','Bervariasi','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Gunung+Sibayak',1),
('Istana Maimun','istana-maimun',3,'Kota Medan','Jl. Brigjend Katamso, Medan','Bangunan bersejarah Kesultanan Deli dengan perpaduan arsitektur Melayu, Islam, Spanyol, dan Italia.','Area museum, toko suvenir, pemandu','08.00–17.00 WIB','Cek pengelola','https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Istana+Maimun',1),
('Pantai Pandan','pantai-pandan',2,'Kabupaten Tapanuli Tengah','Pandan, Tapanuli Tengah','Pantai dengan hamparan pasir dan suasana pesisir yang menjadi tujuan rekreasi masyarakat dan wisatawan.','Warung, area parkir, penginapan sekitar','Setiap hari','Umumnya gratis, fasilitas berbayar','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Pantai+Pandan+Tapanuli+Tengah',0),
('Taman Alam Lumbini','taman-alam-lumbini',3,'Kabupaten Karo','Berastagi, Kabupaten Karo','Kompleks pagoda dengan arsitektur khas Asia yang berada di kawasan sejuk Berastagi.','Area taman, parkir, area foto','08.00–17.00 WIB','Cek pengelola','https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Taman+Alam+Lumbini',0),
('Rahmat International Wildlife Museum','rahmat-wildlife-museum',3,'Kota Medan','Medan, Sumatera Utara','Museum satwa yang menampilkan koleksi edukatif untuk mengenal keanekaragaman fauna.','Ruang pamer, fasilitas edukasi','10.00–17.00 WIB','Cek pengelola','https://images.unsplash.com/photo-1564349683136-77e08dba1ef7?auto=format&fit=crop&w=1200&q=85','https://www.google.com/maps/search/?api=1&query=Rahmat+International+Wildlife+Museum',0);
