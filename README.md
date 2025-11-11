# Web Security Labs - Nama NIM

Repositori ini berisi aplikasi web sederhana untuk pengujian kerentanan keamanan web.

Modul yang diuji:
1. Login (SQL Injection)
2. Form Komentar (Cross Site Scripting)
3. Form Upload (Upload Injection)
4. Halaman Profil (Broken Access Control)

Tiap modul memiliki versi rentan dan versi aman dengan teknik mitigasi seperti prepared statement, htmlspecialchars, validasi file, dan kontrol akses session.

Cara pakai:
- Siapkan database dan tabel users untuk modul login.
- Jalankan aplikasi di server lokal (XAMPP/LAMP).
- Akses modul versi rentan dan aman melalui index.php.
