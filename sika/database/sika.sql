CREATE TABLE prodi (id_prodi INT AUTO_INCREMENT PRIMARY KEY, kode_prodi VARCHAR(10) NOT NULL UNIQUE,
 nama_prodi VARCHAR(100) NOT NULL) ENGINE=InnoDB;
CREATE TABLE mahasiswa (nim VARCHAR(20) PRIMARY KEY, nama VARCHAR(100) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE, angkatan YEAR NOT NULL, id_prodi INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_prodi) REFERENCES prodi(id_prodi) ON UPDATE CASCADE) ENGINE=InnoDB;
CREATE TABLE mata_kuliah (kode_mk VARCHAR(15) PRIMARY KEY, nama_mk VARCHAR(100) NOT NULL,
 sks TINYINT UNSIGNED NOT NULL, semester TINYINT UNSIGNED NOT NULL) ENGINE=InnoDB;
CREATE TABLE krs (id_krs INT AUTO_INCREMENT PRIMARY KEY, nim VARCHAR(20) NOT NULL, kode_mk VARCHAR(15) NOT NULL,
 tahun_akademik VARCHAR(9) NOT NULL, semester_ambil ENUM('Ganjil','Genap') NOT NULL,
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON UPDATE CASCADE ON DELETE CASCADE,
 FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk) ON UPDATE CASCADE,
 UNIQUE (nim, kode_mk, tahun_akademik, semester_ambil)) ENGINE=InnoDB;
INSERT INTO prodi (kode_prodi,nama_prodi) VALUES ('TI','Teknik Informatika'),('SI','Sistem Informasi');
INSERT INTO mahasiswa (nim,nama,email,angkatan,id_prodi) VALUES
 ('24010001','Andi Saputra','andi@sika.test',2024,1),('24010002','Siti Rahma','siti@sika.test',2024,1),
 ('24020001','Budi Santoso','budi@sika.test',2024,2);
INSERT INTO mata_kuliah VALUES ('ABP301','Aplikasi Berbasis Platform',3,3),('BD202','Basis Data',3,2);
INSERT INTO krs (nim,kode_mk,tahun_akademik,semester_ambil) VALUES ('24010001','ABP301','2026/2027','Ganjil');
