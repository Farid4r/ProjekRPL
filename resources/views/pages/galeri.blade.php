@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>🖼️ Galeri</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <span>Galeri</span>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <h2>Galeri Kegiatan</h2>
                <p>Dokumentasi kegiatan dan momen berharga di SMA Negeri 1</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=400&h=400&fit=crop" alt="Upacara Bendera">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?w=400&h=400&fit=crop" alt="Kegiatan Belajar">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=400&h=400&fit=crop" alt="Perpustakaan">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=400&h=400&fit=crop" alt="Laboratorium">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=400&h=400&fit=crop" alt="Olahraga">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=400&h=400&fit=crop" alt="Wisuda">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=400&h=400&fit=crop" alt="Prestasi">
                </div>
                <div class="gallery-item animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400&h=400&fit=crop" alt="Ekstrakurikuler">
                </div>
            </div>
        </div>
    </section>
@endsection
