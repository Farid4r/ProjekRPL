@extends('layouts.admin')

@section('title', 'Daftar Artikel')
@section('page-title', 'Daftar Artikel')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>📋 Semua Artikel</h3>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm">➕ Tambah Artikel</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $index => $article)
                    <tr>
                        <td>{{ $articles->firstItem() + $index }}</td>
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
                        <td>{{ $article->author->name ?? '-' }}</td>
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
                        <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada artikel.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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
@endsection
