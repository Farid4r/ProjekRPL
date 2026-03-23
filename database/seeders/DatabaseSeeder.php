<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $articles = [
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027',
                'content' => 'Sekolah kami membuka pendaftaran peserta didik baru untuk tahun ajaran 2026/2027. Pendaftaran dibuka mulai tanggal 1 April hingga 30 Juni 2026. Persyaratan pendaftaran meliputi: fotokopi akta kelahiran, kartu keluarga, rapor terakhir, dan pas foto 3x4 sebanyak 4 lembar. Formulir pendaftaran dapat diunduh melalui website resmi sekolah atau diambil langsung di kantor tata usaha. Untuk informasi lebih lanjut, silakan hubungi panitia PPDB di nomor (021) 123-4567.',
                'category' => 'PPDB',
                'status' => 'publish',
            ],
            [
                'title' => 'Juara 1 Olimpiade Sains Tingkat Provinsi',
                'content' => 'Dengan bangga kami mengumumkan bahwa siswa kelas XI IPA, Muhammad Rizki Pratama, berhasil meraih Juara 1 dalam Olimpiade Sains Nasional tingkat Provinsi bidang Fisika. Prestasi ini merupakan bukti nyata dari kerja keras dan dedikasi siswa serta bimbingan dari para guru pembina. Sekolah memberikan apresiasi yang tinggi atas pencapaian luar biasa ini. Muhammad Rizki akan mewakili provinsi dalam Olimpiade Sains Nasional tingkat nasional yang akan diselenggarakan bulan depan.',
                'category' => 'Prestasi',
                'status' => 'publish',
            ],
            [
                'title' => 'Kegiatan Class Meeting Semester Genap 2026',
                'content' => 'Dalam rangka mengisi waktu setelah ujian akhir semester, sekolah mengadakan kegiatan Class Meeting yang berlangsung selama 3 hari. Berbagai lomba diselenggarakan seperti futsal, voli, badminton, cerdas cermat, lomba menyanyi, dan fashion show. Kegiatan ini bertujuan untuk mempererat hubungan antar siswa dan mengembangkan bakat serta minat di luar akademik. Antusiasme siswa sangat tinggi dengan partisipasi dari seluruh kelas.',
                'category' => 'Kegiatan',
                'status' => 'publish',
            ],
            [
                'title' => 'Workshop Pengembangan Kurikulum Merdeka',
                'content' => 'Sekolah menyelenggarakan workshop pengembangan Kurikulum Merdeka bagi seluruh tenaga pendidik. Workshop ini menghadirkan narasumber dari Dinas Pendidikan setempat dan bertujuan untuk meningkatkan pemahaman guru dalam implementasi kurikulum terbaru. Materi yang dibahas meliputi penyusunan modul ajar, asesmen formatif, dan proyek penguatan profil pelajar Pancasila. Workshop berlangsung selama dua hari dan diikuti oleh 45 guru dari berbagai bidang studi.',
                'category' => 'Akademik',
                'status' => 'publish',
            ],
            [
                'title' => 'Renovasi Laboratorium Komputer Tahap 2',
                'content' => 'Sekolah sedang melakukan renovasi laboratorium komputer tahap kedua. Renovasi ini meliputi penambahan 20 unit komputer baru, peningkatan jaringan internet, dan pemasangan AC untuk kenyamanan belajar. Diharapkan laboratorium baru ini dapat mendukung kegiatan belajar mengajar yang lebih modern dan efektif. Renovasi diperkirakan akan selesai pada akhir bulan ini.',
                'category' => 'Fasilitas',
                'status' => 'draft',
            ],
            [
                'title' => 'Program Beasiswa untuk Siswa Berprestasi',
                'content' => 'Sekolah bekerja sama dengan beberapa universitas ternama menawarkan program beasiswa bagi siswa berprestasi. Program ini terbuka untuk siswa kelas XII yang memiliki nilai rapor rata-rata minimal 85 dan aktif dalam kegiatan ekstrakurikuler. Seleksi meliputi tes akademik, wawancara, dan penilaian portofolio. Pendaftaran dibuka mulai bulan April hingga Mei 2026.',
                'category' => 'Akademik',
                'status' => 'publish',
            ],
        ];

        foreach ($articles as $article) {
            Article::create([
                'title' => $article['title'],
                'slug' => Str::slug($article['title']),
                'content' => $article['content'],
                'category' => $article['category'],
                'author_id' => $admin->id,
                'status' => $article['status'],
            ]);
        }
    }
}
