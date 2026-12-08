# Wisata Alam Ciamis (PHP MVC + MySQL)

## Cara menjalankan
1. Install XAMPP (Apache + MySQL), taruh folder ini di `htdocs/wisata-ciamis`.
2. Buka phpMyAdmin, import `database.sql`.
3. Cek `config/config.php` (default user root, tanpa password).
4. Buka http://localhost/wisata-ciamis/
5. Admin: http://localhost/wisata-ciamis/index.php?page=admin  (admin / password)

## Struktur MVC
- models/      : akses database (Wisata, User)
- views/       : tampilan HTML
- controllers/ : logika, menghubungkan model dan view
- index.php    : router (front controller)