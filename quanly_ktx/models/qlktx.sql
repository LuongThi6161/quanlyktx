-- Import file nay vao database da duoc tao san trong phpMyAdmin.
-- Tren hosting mien phi, tai khoan MySQL thuong khong co quyen CREATE DATABASE.
-- Hay mo dung database duoc cap, roi chon Import file nay.

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    hoten VARCHAR(150) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS phong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    maphong VARCHAR(50) NOT NULL UNIQUE,
    tenphong VARCHAR(150) DEFAULT NULL,
    loaiphong VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sinhvien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL UNIQUE,
    hoten VARCHAR(150) NOT NULL,
    lop VARCHAR(100) DEFAULT NULL,
    khoa VARCHAR(150) DEFAULT NULL,
    sodienthoai VARCHAR(30) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    maphong VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sinhvien_maphong (maphong)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS diennuoc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    maphong VARCHAR(50) NOT NULL,
    chisodien INT NOT NULL DEFAULT 0,
    chisonuoc INT NOT NULL DEFAULT 0,
    thang VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_diennuoc_maphong (maphong)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vipham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    noidungvipham TEXT NOT NULL,
    ngayvipham DATE DEFAULT NULL,
    hinhthucphat VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_vipham_masv (masv)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO admin (username, password, hoten)
SELECT 'admin', '123456', 'Quan tri vien'
WHERE NOT EXISTS (SELECT 1 FROM admin WHERE username = 'admin');

INSERT INTO phong (maphong, tenphong, loaiphong)
SELECT 'A101', 'Phong A101', '4 sinh vien'
WHERE NOT EXISTS (SELECT 1 FROM phong WHERE maphong = 'A101');

INSERT INTO sinhvien (masv, hoten, lop, khoa, sodienthoai, email, maphong)
SELECT 'SV001', 'Nguyen Van An', 'CNTT01', 'Cong nghe thong tin', '0900000001', 'sv001@example.com', 'A101'
WHERE NOT EXISTS (SELECT 1 FROM sinhvien WHERE masv = 'SV001');
