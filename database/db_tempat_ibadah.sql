CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    username VARCHAR(100),
    password TEXT,
    role ENUM('super_admin','admin_tempat'),
    id_tempat INT NULL
);

CREATE TABLE jenis_ibadah (
    id_jenis INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(100),
    agama VARCHAR(100)
);

CREATE TABLE tempat_ibadah (
    id_tempat INT AUTO_INCREMENT PRIMARY KEY,
    id_jenis INT,
    nama_tempat VARCHAR(150),
    alamat TEXT,
    latitude VARCHAR(50),
    longitude VARCHAR(50),
    foto VARCHAR(255)
);
