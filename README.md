Role Admin
a. Melakukan login untuk masuk ke dashboard admin sebagai pengelola utama sistem.
b. Kelola Pengguna: Mengatur akun yang terdaftar di dalam sistem, termasuk pengelolaan hak akses atau peran pengguna (user, EO, petugas, dan admin).
c. Kelola Konser (Publikasi dan Hapus): Meninjau daftar konser yang diajukan atau dibuat oleh EO, memublikasikan konser agar muncul di halaman pembeli, maupun menghapus konser yang tidak sesuai atau sudah tidak berlaku.
d. Laporan: Memantau laporan pendapatan yang diperoleh khusus dari biaya layanan (admin_fee) pada setiap tiket yang terjual.

Role EO (Event Organizer)
a. Melakukan login untuk masuk ke dashboard EO.
b. Kelola Event: Membuat dan mengelola informasi konser (judul, deskripsi, jadwal, lokasi, poster konser) serta mengatur kategori tiket, harga, dan kuota tiket yang tersedia sebelum dipublikasikan oleh admin.
c. Laporan Penjualan: Memantau performa penjualan tiket khusus untuk event yang dikelolanya, mulai dari sisa kuota, jumlah pesanan masuk, hingga total pendapatan bersih dari penjualan tiket.

Role User (Pembeli)
a. Membuka halaman utama/daftar konser yang telah dipublikasikan, melakukan registrasi atau login, lalu masuk ke dashboard user.
b. Pesan Tiket: Memilih konser dan kategori tiket, menentukan jumlah tiket serta metode pembayaran, lalu membuat pesanan (status pending dengan batas waktu bayar) dan menyelesaikan pembayaran hingga status berubah menjadi paid serta E-Ticket aktif.
c. Riwayat Pesanan: Memantau seluruh daftar transaksi yang pernah dilakukan (pending, paid, maupun expired), melihat detail kode pembayaran atau status pesanan, serta mengunduh E-Ticket untuk pesanan yang sudah lunas.

Role Petugas
a. Melakukan login untuk masuk ke dashboard petugas saat pelaksanaan acara.
b. Scan Tiket: Memindai atau memverifikasi kode E-Ticket milik pengunjung di pintu masuk venue untuk memastikan tiket berstatus paid dan belum pernah digunakan, lalu mencatat waktu check-in (checked_in_at).
c. Riwayat Scan: Melihat daftar dan log tiket pengunjung yang telah berhasil dipindai atau melakukan check-in sebagai bukti kehadiran di lokasi konser.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
