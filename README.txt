Cara pakai:
1. Import schema.sql ke MySQL (phpMyAdmin / CLI).
2. Letakkan folder manajemen_tugas di C:\laragon\www\ atau sesuai webroot.
3. Sesuaikan koneksi di app/init.php bila perlu.
4. Buka http://localhost/manajemen_tugas/register.php untuk membuat akun user, atau buat admin via DB manual.
5. Login via login.php.
Catatan export PDF: untuk export otomatis ke PDF, install dompdf via composer:
composer require dompdf/dompdf
Jika tidak ada, gunakan opsi Print View lalu Print -> Save as PDF.
