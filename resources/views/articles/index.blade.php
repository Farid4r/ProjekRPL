@extends('layouts.public')

@section('title', 'Berita')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>📰 Berita & Artikel</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <span>Berita</span>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <form action="{{ route('berita.index') }}" method="GET" class="search-bar">
                <input type="text" name="search" placeholder="Cari berita..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">🔍 Cari</button>
            </form>

            <div class="articles-grid">
                @forelse($articles as $article)
                    <div class="article-card animate-on-scroll">
                        <div class="article-card-thumb">
                            @if($article->thumbnail)
                                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c476?w=400&h=250&fit=crop" alt="{{ $article->title }}">
                            @endif
                            <span class="article-card-category">{{ $article->category }}</span>
                        </div>
                        <div class="article-card-body">
                            <h3 class="article-card-title">
                                <a href="{{ route('berita.show', $article->slug) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="article-card-excerpt">{{ $article->excerpt }}</p>
                            <div class="article-card-meta">
                                <span class="date">📅 {{ $article->created_at->format('d M Y') }}</span>
                                <a href="{{ route('berita.show', $article->slug) }}" class="read-more">Baca Selengkapnya →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; grid-column: 1 / -1; padding: 3rem;">
                        <p style="font-size: 3rem; margin-bottom: 1rem;">📭</p>
                        <h3 style="color: var(--text-muted);">Tidak ada berita ditemukan</h3>
                        <p style="color: var(--text-muted);">Coba gunakan kata kunci lain.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($articles->hasPages())
                <div class="pagination-wrapper">
                    @if($articles->onFirstPage())
                        <span class="page-link disabled">«</span>
                    @else
                        <a href="{{ $articles->previousPageUrl() }}" class="page-link">«</a>
                    @endif

                    @foreach($articles->links()->elements as $element)
                        @if(is_string($element))
                            <span class="page-link disabled">{{ $element }}</span>
                        @endif
                        @if(is_array($element))
                            @foreach($element as $page => $url)
                                <a href="{{ $url }}" class="page-link {{ $page == $articles->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                            @endforeach
                        @endif
                    @endforeach

                    @if($articles->hasMorePages())
                        <a href="{{ $articles->nextPageUrl() }}" class="page-link">»</a>
                    @else
                        <span class="page-link disabled">»</span>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
