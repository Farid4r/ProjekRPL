@extends('layouts.public')

@section('title', 'Profil Sekolah')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>🏫 Profil Sekolah</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <span>Profil</span>
            </div>
        </div>
    </div>

    <section class="content-page">
        <div class="container">
            <div class="content-card animate-on-scroll">
                <h2>Tentang SMA Negeri 1</h2>
                <p>
                    SMA Negeri 1 adalah salah satu sekolah menengah atas unggulan yang berlokasi di Jakarta.
                    Didirikan pada tahun 1985, sekolah ini telah menghasilkan ribuan lulusan yang berkontribusi
                    dalam berbagai bidang kehidupan, baik di tingkat nasional maupun internasional.
                </p>
                <p>
                    Dengan mengusung konsep pendidikan holistik, SMA Negeri 1 tidak hanya fokus pada pengembangan
                    akademik, tetapi juga pembentukan karakter, keterampilan kepemimpinan, dan kreativitas siswa.
                    Kurikulum yang diterapkan mengikuti standar nasional dengan pengayaan materi yang disesuaikan
                    dengan perkembangan zaman.
                </p>

                <h3>Sejarah Singkat</h3>
                <p>
                    Bermula dari sekolah kecil dengan hanya 3 ruang kelas, SMA Negeri 1 kini telah berkembang
                    menjadi sekolah dengan fasilitas modern dan lengkap. Akreditasi A yang diraih secara konsisten
                    menjadi bukti komitmen kami terhadap kualitas pendidikan.
                </p>
            </div>

            <div style="margin-top: 3rem;">
                <div class="section-header animate-on-scroll">
                    <h2>Fasilitas Sekolah</h2>
                    <p>Fasilitas modern untuk mendukung proses belajar mengajar</p>
                </div>
                <div class="facilities-grid">
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">🔬</div>
                        <h4>Lab IPA</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">💻</div>
                        <h4>Lab Komputer</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">📚</div>
                        <h4>Perpustakaan</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">🕌</div>
                        <h4>Masjid</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">⚽</div>
                        <h4>Lapangan Olahraga</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">🎨</div>
                        <h4>Ruang Seni</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">🏥</div>
                        <h4>UKS</h4>
                    </div>
                    <div class="facility-card animate-on-scroll">
                        <div class="facility-icon">🍽️</div>
                        <h4>Kantin</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
