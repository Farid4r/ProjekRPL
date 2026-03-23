@extends('layouts.public')

@section('title', 'PPDB')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>📋 Penerimaan Peserta Didik Baru</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <span>PPDB</span>
            </div>
        </div>
    </div>

    <section class="content-page">
        <div class="container" style="max-width: 800px;">
            <div class="content-card animate-on-scroll">
                <h2>PPDB Tahun Ajaran 2026/2027</h2>
                <p>
                    SMA Negeri 1 membuka pendaftaran peserta didik baru untuk tahun ajaran 2026/2027.
                    Pendaftaran dapat dilakukan secara online maupun offline di kantor sekolah.
                </p>

                <h3>Persyaratan</h3>
                <ul>
                    <li>Fotokopi Akta Kelahiran (2 lembar)</li>
                    <li>Fotokopi Kartu Keluarga (2 lembar)</li>
                    <li>Fotokopi Rapor SMP/MTs semester 1-5</li>
                    <li>Ijazah/Surat Keterangan Lulus SMP/MTs</li>
                    <li>Pas Foto 3x4 berwarna (4 lembar)</li>
                    <li>Surat Keterangan Sehat dari Dokter</li>
                    <li>SKHUN atau surat pengganti</li>
                </ul>
            </div>

            <div style="margin-top: 3rem;">
                <div class="section-header animate-on-scroll">
                    <h2>Alur Pendaftaran</h2>
                    <p>Ikuti langkah-langkah berikut untuk mendaftar</p>
                </div>

                <div class="ppdb-timeline">
                    <div class="timeline-item animate-on-scroll">
                        <div class="timeline-dot">1</div>
                        <div class="timeline-content">
                            <h4>Registrasi Online</h4>
                            <p>Buat akun dan isi formulir pendaftaran secara online melalui website PPDB. (1 April - 30 Juni 2026)</p>
                        </div>
                    </div>
                    <div class="timeline-item animate-on-scroll">
                        <div class="timeline-dot">2</div>
                        <div class="timeline-content">
                            <h4>Upload Dokumen</h4>
                            <p>Unggah berkas persyaratan yang dibutuhkan dalam format PDF/JPG.</p>
                        </div>
                    </div>
                    <div class="timeline-item animate-on-scroll">
                        <div class="timeline-dot">3</div>
                        <div class="timeline-content">
                            <h4>Verifikasi Berkas</h4>
                            <p>Panitia akan memverifikasi kelengkapan dan keabsahan berkas yang diunggah.</p>
                        </div>
                    </div>
                    <div class="timeline-item animate-on-scroll">
                        <div class="timeline-dot">4</div>
                        <div class="timeline-content">
                            <h4>Seleksi</h4>
                            <p>Proses seleksi berdasarkan nilai rapor, zonasi, dan prestasi.</p>
                        </div>
                    </div>
                    <div class="timeline-item animate-on-scroll">
                        <div class="timeline-dot">5</div>
                        <div class="timeline-content">
                            <h4>Pengumuman</h4>
                            <p>Hasil seleksi diumumkan melalui website dan papan pengumuman sekolah.</p>
                        </div>
                    </div>
                    <div class="timeline-item animate-on-scroll">
                        <div class="timeline-dot">6</div>
                        <div class="timeline-content">
                            <h4>Daftar Ulang</h4>
                            <p>Siswa yang diterima melakukan daftar ulang dan pembayaran administrasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
