@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>📞 Kontak Kami</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <span>Kontak</span>
            </div>
        </div>
    </div>

    <section class="content-page">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info-card animate-on-scroll">
                    <h3>Informasi Kontak</h3>

                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h4>Alamat</h4>
                            <p>Jl. Pendidikan No. 1, Kecamatan Pendidikan, Jakarta Selatan, 12345</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div>
                            <h4>Telepon</h4>
                            <p>(021) 123-4567</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div>
                            <h4>Email</h4>
                            <p>info@sman1.sch.id</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">🕐</div>
                        <div>
                            <h4>Jam Operasional</h4>
                            <p>Senin - Jumat: 07:00 - 15:00 WIB<br>Sabtu: 07:00 - 12:00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="contact-info-card animate-on-scroll">
                    <h3>Media Sosial</h3>
                    <div class="contact-item">
                        <div class="contact-icon">📘</div>
                        <div>
                            <h4>Facebook</h4>
                            <p>facebook.com/sman1official</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📸</div>
                        <div>
                            <h4>Instagram</h4>
                            <p>@sman1official</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">🐦</div>
                        <div>
                            <h4>Twitter</h4>
                            <p>@sman1official</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📺</div>
                        <div>
                            <h4>YouTube</h4>
                            <p>SMA Negeri 1 Official</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
