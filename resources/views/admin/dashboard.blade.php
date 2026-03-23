@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- ═══ STAT CARDS ═══ --}}
    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="stat-icon-wrap blue">📝</div>
            <div>
                <div class="stat-value">{{ $totalArticles }}</div>
                <div class="stat-label">Total Artikel</div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="stat-icon-wrap green">✅</div>
            <div>
                <div class="stat-value">{{ $publishedCount }}</div>
                <div class="stat-label">Published</div>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="stat-icon-wrap yellow">⏳</div>
            <div>
                <div class="stat-value">{{ $draftCount }}</div>
                <div class="stat-label">Draft</div>
            </div>
        </div>
    </div>

    {{-- ═══ RECENT ARTICLES TABLE ═══ --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>📋 Artikel Terbaru</h3>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm">➕ Tambah Artikel</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentArticles as $article)
                    <tr>
                        <td class="article-title-cell">
                            <a href="{{ route('admin.articles.edit', $article) }}">{{ Str::limit($article->title, 50) }}</a>
                        </td>
                        <td>{{ $article->category }}</td>
                        <td>
                            @if($article->status === 'publish')
                                <span class="badge badge-success">✅ Published</span>
                            @else
                                <span class="badge badge-warning">⏳ Draft</span>
                            @endif
                        </td>
                        <td>{{ $article->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-secondary btn-sm">✏️</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada artikel. <a href="{{ route('admin.articles.create') }}">Buat artikel pertama →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
