CREATE DATABASE penilaian_mahasiswa;
USE penilaian_mahasiswa;

CREATE TABLE user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50),
    role ENUM('dosen','mahasiswa')
);

CREATE TABLE mahasiswa (
    nim VARCHAR(15) PRIMARY KEY,
    nama VARCHAR(100),
    semester INT,
    jurusan VARCHAR(50),
    domisili VARCHAR(50)
);

CREATE TABLE nilai (
    id_nilai INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(15),
    uts INT,
    uas INT,
    nilai_akhir FLOAT,
    grade CHAR(1)
);

INSERT INTO user VALUES
(1,'dosen1','123','dosen'),
(2,'mhs1','123','mahasiswa');

INSERT INTO mahasiswa VALUES
('2023001','Adelia Anggraeni',4,'Sistem Informasi','Bogor');
