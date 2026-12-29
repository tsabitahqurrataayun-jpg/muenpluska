# Website SMP Muhammadiyah 6 Surakarta (satu proyek, dua panel)

- Web utama (publik): http://127.0.0.1:8000/  (beranda, artikel di /berita, formulir di /formulir). Tidak ada link login.
- Panel pengelola (admin): http://127.0.0.1:8000/pengelola  (login di /pengelola/masuk)

Artikel yang diterbitkan di panel pengelola langsung tampil di web utama (database yang sama).

## Pemasangan
1. copy .env.example .env
2. composer install
3. php artisan key:generate
4. php artisan migrate --seed
5. php artisan storage:link
6. php artisan serve

Akun awal (ganti kata sandi setelah login pertama):
- Nama pengguna: admin
- Kata sandi: Smp6-Admin!2026
