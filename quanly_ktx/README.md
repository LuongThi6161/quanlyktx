# Quan ly ky tuc xa

## Cau truc moi

Du an da duoc sap xep theo kieu cua `htdocs`:

- `assets/`: CSS va hinh anh giao dien.
- `config/`: cau hinh database.
- `controllers/`: cac file dieu huong nhanh.
- `models/`: file SQL khoi tao database.
- `tools/`: cong cu setup/test.
- `uploads/`: thu muc upload.
- `views/`: giao dien admin va sinh vien.

## Cach chay tren XAMPP

1. Giai nen thu muc `quanly_ktx` vao `C:\xampp\htdocs`.
2. Mo XAMPP va start Apache, MySQL.
3. Chay setup database: `http://localhost/quanly_ktx/tools/setup.php`.
4. Dang nhap admin: `http://localhost/quanly_ktx/login.php?tab=admin`.

## Import SQL tren hosting/phpMyAdmin

Neu phpMyAdmin bao loi `#1044 Access denied ... to database 'qlktx'`, dung tao database bang file SQL.
Hay chon database da duoc hosting cap san, sau do Import file `models/qlktx.sql`.
File SQL nay da bo lenh `CREATE DATABASE` va `USE qlktx` de phu hop voi hosting khong cap quyen tao database.

Sau khi import, sua thong tin trong `config/database.php` cho dung host, user, password va ten database hosting cap.

Tai khoan admin mac dinh khi chua co bang `admin`:

- Tai khoan: `admin`
- Mat khau: `123456`

Tai khoan sinh vien mau sau khi setup:

- Ma sinh vien: `SV001`
- So dien thoai: `0900000001`
