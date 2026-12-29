<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin utama (super admin). GANTI kata sandi setelah pertama kali login.
        $admin = User::firstOrCreate(
            ['email' => 'admin@smp6.sch.id'],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('Smp6-Admin!2026'),
                'role' => 'super_admin',
            ]
        );

        $kategori = collect([
            ['Kegiatan', 'kegiatan'],
            ['Keagamaan', 'keagamaan'],
            ['Prestasi', 'prestasi'],
            ['Akademik', 'akademik'],
            ['Pengumuman', 'pengumuman'],
        ])->mapWithKeys(fn ($row) => [
            $row[0] => Kategori::firstOrCreate(['slug' => $row[1]], ['nama' => $row[0]]),
        ]);

        // Contoh artikel (ganti dengan berita asli sekolah)
        $contoh = [
            ['Peringatan Hari Guru Nasional di SMP Muhammadiyah 6', 'Kegiatan', '2026-11-25',
                'Seluruh warga sekolah mengikuti upacara dan kegiatan apresiasi untuk para guru dan tenaga kependidikan.',
                "Dalam rangka memperingati Hari Guru Nasional, SMP Muhammadiyah 6 Surakarta menggelar upacara bersama dan kegiatan apresiasi bagi seluruh guru serta tenaga kependidikan.\n\nRangkaian acara diisi dengan pembacaan puisi oleh siswa, penampilan kesenian, dan penyerahan kenang-kenangan kepada para pendidik."],
            ["Siswa Tahfidz Ikuti Khataman Al-Qur'an Semester Ganjil", 'Keagamaan', '2026-12-12',
                'Sejumlah siswa menyelesaikan target hafalan dan mengikuti khataman bersama di mushola sekolah.',
                "Khataman Al-Qur'an semester ganjil diikuti oleh siswa-siswi Kelas Tahfidz yang telah mencapai target hafalan.\n\nKegiatan ini diharapkan menjadi motivasi bagi siswa lain untuk terus menjaga hafalan."],
            ['Pekan Karya Ilmiah Siswa Digelar di Lab Komputer', 'Akademik', '2026-12-18',
                'Siswa memamerkan hasil penelitian sederhana yang dikerjakan selama satu semester.',
                "Pekan karya ilmiah siswa berlangsung di laboratorium komputer dengan menampilkan proyek penelitian sederhana dari siswa kelas VII hingga IX."],
            ['Penerimaan Siswa Baru 2027 Resmi Dibuka', 'Pengumuman', '2027-01-01',
                'Pendaftaran tahun ajaran 2027/2028 dibuka mulai 1 Januari hingga 31 Mei 2027.',
                "Pendaftaran siswa baru tahun ajaran 2027/2028 dibuka secara online melalui website sekolah.\n\nCalon siswa dapat memilih program Kelas Tahfidz atau Kelas Reguler."],
        ];

        foreach ($contoh as [$judul, $kat, $tgl, $ringkasan, $isi]) {
            Berita::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($judul)],
                [
                    'user_id' => $admin->id,
                    'kategori_id' => $kategori[$kat]->id,
                    'judul' => $judul,
                    'ringkasan' => $ringkasan,
                    'isi' => '<p>'.str_replace("\n\n", '</p><p>', e($isi)).'</p>',
                    'tanggal_kegiatan' => $tgl,
                    'status' => 'published',
                    'published_at' => $tgl.' 08:00:00',
                ]
            );
        }
    }
}
