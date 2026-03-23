@extends('layouts.public')

@section('title', 'Visi & Misi')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>🎯 Visi & Misi</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <span>Visi & Misi</span>
            </div>
        </div>
    </div>

    <section class="content-page">
        <div class="container" style="max-width: 800px;">
            <div class="visi-misi-card animate-on-scroll">
                <h3>🔭 Visi</h3>
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--text);">
                    Menjadi sekolah unggulan yang menghasilkan lulusan berilmu, beriman, berkarakter, dan
                    berdaya saing global, serta mampu berkontribusi positif bagi masyarakat dan bangsa.
                </p>
            </div>

            <div class="visi-misi-card animate-on-scroll">
                <h3>🚀 Misi</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-light); display: flex; gap: 0.75rem; align-items: flex-start;">
                        <span style="color: var(--accent); font-weight: 700;">01</span>
                        Menyelenggarakan pendidikan berkualitas yang berlandaskan kurikulum terkini dan inovatif.
                    </li>
                    <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-light); display: flex; gap: 0.75rem; align-items: flex-start;">
                        <span style="color: var(--accent); font-weight: 700;">02</span>
                        Mengembangkan potensi siswa secara optimal melalui kegiatan akademik dan non-akademik.
                    </li>
                    <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-light); display: flex; gap: 0.75rem; align-items: flex-start;">
                        <span style="color: var(--accent); font-weight: 700;">03</span>
                        Membentuk karakter siswa yang beriman, bertaqwa, berakhlak mulia, dan cinta tanah air.
                    </li>
                    <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-light); display: flex; gap: 0.75rem; align-items: flex-start;">
                        <span style="color: var(--accent); font-weight: 700;">04</span>
                        Menciptakan lingkungan belajar yang kondusif, aman, dan menyenangkan.
                    </li>
                    <li style="padding: 0.75rem 0; display: flex; gap: 0.75rem; align-items: flex-start;">
                        <span style="color: var(--accent); font-weight: 700;">05</span>
                        Menjalin kerja sama dengan berbagai pihak untuk meningkatkan mutu pendidikan.
                    </li>
                </ul>
            </div>

            <div class="visi-misi-card animate-on-scroll">
                <h3>🎯 Tujuan</h3>
                <ul style="list-style: disc; padding-left: 1.5rem; line-height: 2;">
                    <li>Meningkatkan prestasi akademik dan non-akademik siswa di tingkat regional dan nasional</li>
                    <li>Menghasilkan lulusan yang siap melanjutkan ke perguruan tinggi berkualitas</li>
                    <li>Membangun budaya literasi dan riset di kalangan siswa</li>
                    <li>Mewujudkan sekolah yang berwawasan lingkungan dan berbudaya</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
