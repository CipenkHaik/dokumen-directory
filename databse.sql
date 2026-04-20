CREATE DATABASE db_dokumen;
USE db_dokumen;

CREATE TABLE dokumen_path (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_asli VARCHAR(255) NOT NULL,
    nama_disimpan VARCHAR(255) NOT NULL,
    lokasi_file VARCHAR(255) NOT NULL,
    waktu_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
