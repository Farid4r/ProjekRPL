@extends('layouts.public')

@section('title', $article->title)

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>📰 Detail Berita</h1>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> / <a href="{{ route('berita.index') }}">Berita</a> / <span>Detail</span>
            </div>
        </div>
    </div>

    <div class="article-detail">
        <a href="{{ route('berita.index') }}" class="back-link">← Kembali ke Berita</a>

        <span class="article-category-badge">{{ $article->category }}</span>
        <h1>{{ $article->title }}</h1>

        <div class="article-meta">
            <span>📅 {{ $article->created_at->format('d F Y') }}</span>
            <span>👤 {{ $article->author->name ?? 'Admin' }}</span>
        </div>

        @if($article->thumbnail)
            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="article-featured-image">
        @else
            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c476?w=800&h=400&fit=crop" alt="{{ $article->title }}" class="article-featured-image">
        @endif

        <div class="article-body">
            {!! nl2br(e($article->content)) !!}
        </div>

        @if($related->count() > 0)
            <div class="related-section">
                <h2>Artikel Terkait</h2>
                <div class="articles-grid">
                    @foreach($related as $relArticle)
                        <div class="article-card">
                            <div class="article-card-thumb">
                                @if($relArticle->thumbnail)
                                    <img src="{{ asset('storage/' . $relArticle->thumbnail) }}" alt="{{ $relArticle->title }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c476?w=400&h=250&fit=crop" alt="{{ $relArticle->title }}">
                                @endif
                                <span class="article-card-category">{{ $relArticle->category }}</span>
                            </div>
                            <div class="article-card-body">
                                <h3 class="article-card-title">
                                    <a href="{{ route('berita.show', $relArticle->slug) }}">{{ $relArticle->title }}</a>
                                </h3>
                                <p class="article-card-excerpt">{{ $relArticle->excerpt }}</p>
                                <div class="article-card-meta">
                                    <span class="date">📅 {{ $relArticle->created_at->format('d M Y') }}</span>
                                    <a href="{{ route('berita.show', $relArticle->slug) }}" class="read-more">Baca →</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
