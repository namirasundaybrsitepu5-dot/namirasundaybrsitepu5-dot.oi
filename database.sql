CREATE DATABASE IF NOT EXISTS pemilihan_osis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pemilihan_osis;

CREATE TABLE students (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nis VARCHAR(40) NOT NULL UNIQUE,
 nama VARCHAR(120) NOT NULL,
 kelas VARCHAR(40) NOT NULL,
 aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE candidates (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nomor_urut INT NOT NULL UNIQUE,
 nama VARCHAR(180) NOT NULL,
 kelas VARCHAR(40) NOT NULL,
 visi TEXT,
 misi TEXT,
 foto VARCHAR(500) DEFAULT NULL,
 aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE votes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id INT UNSIGNED NOT NULL UNIQUE,
 candidate_id INT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_vote_student FOREIGN KEY(student_id) REFERENCES students(id),
 CONSTRAINT fk_vote_candidate FOREIGN KEY(candidate_id) REFERENCES candidates(id)
) ENGINE=InnoDB;

CREATE TABLE admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Login admin awal: username admin, password admin123
-- GANTI password ini segera setelah instalasi.
INSERT INTO admins(username,password_hash)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Data pasangan calon OSIS SMKN SPP Asahan Periode 2026/2027 beserta path foto lokal.
INSERT INTO candidates(nomor_urut,nama,kelas,visi,misi,foto) VALUES
(1,'Erika & Nada','XI','Mewujudkan OSIS yang aktif, aspiratif, dan berintegritas.','Meningkatkan kegiatan positif siswa; menampung aspirasi; memperkuat solidaritas antarjurusan.','assets/img/paslon-01.jpg'),
(2,'Una & Alfi','XI','Mewujudkan lingkungan sekolah yang kreatif, disiplin, dan berprestasi.','Mengembangkan bakat dan minat siswa; menjaga kedisiplinan; mempererat kebersamaan.','assets/img/paslon-02.jpg'),
(3,'Andika & Bayu','XI','Membangun OSIS yang tangguh, inovatif, dan bertanggung jawab.','Mengoptimalkan program kerja OSIS; meningkatkan prestasi akademik dan nonakademik.','assets/img/paslon-03.jpg'),
(4,'Riska & Syamil','XI','Menjadikan OSIS sebagai wadah aspirasi dan kreasi seluruh siswa.','Mendorong partisipasi aktif siswa; menciptakan lingkungan sekolah yang harmonis dan produktif.','assets/img/paslon-04.jpg'),
(5,'Fatika & Cinta','XI','Mewujudkan generasi siswa yang berakhlak mulia, aktif, dan berdaya saing.','Menyelenggarakan kegiatan edukatif dan sosial; meningkatkan kepedulian lingkungan sekolah.','assets/img/paslon-05.jpg'),
(6,'M. Fadli & Fathia','XI','Menciptakan OSIS yang solid, komunikatif, dan inspiratif.','Menjalin sinergi antara siswa dan sekolah; mendukung pengembangan potensi diri siswa.','assets/img/paslon-06.jpg');
