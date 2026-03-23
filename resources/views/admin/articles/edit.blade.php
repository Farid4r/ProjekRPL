@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')

@section('content')
    <div class="admin-card" style="padding: 2rem;">

        @if($errors->any())
            <div class="alert" style="background: var(--danger-light); color: var(--danger); border: 1px solid rgba(229,62,62,0.2);">
                ⚠️
                <ul style="margin: 0; padding-left: 1rem; list-style: disc;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Judul Artikel</label>
                <input type="text" id="title" name="title" class="form-control"
                       value="{{ old('title', $article->title) }}" required>
            </div>

            <div class="form-group">
                <label for="category">Kategori</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(['Umum', 'Akademik', 'Kegiatan', 'Prestasi', 'PPDB', 'Fasilitas'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $article->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="thumbnail">Thumbnail</label>
                @if($article->thumbnail)
                    <div class="current-thumbnail">
                        <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">Thumbnail saat ini:</p>
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Current thumbnail">
                    </div>
                @endif
                <input type="file" id="thumbnail" name="thumbnail" class="form-control" accept="image/*"
                       onchange="previewImage(event)">
                <p style="font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.375rem;">Kosongkan jika tidak ingin mengubah thumbnail.</p>
                <div class="thumbnail-preview" id="thumbnailPreview" style="display: none;">
                    <img id="previewImg" src="" alt="Preview">
                </div>
            </div>

            <div class="form-group">
                <label for="content">Konten Artikel</label>
                <textarea id="content" name="content" class="form-control" required>{{ old('content', $article->content) }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <div class="form-radio-group">
                    <label>
                        <input type="radio" name="status" value="draft" {{ old('status', $article->status) == 'draft' ? 'checked' : '' }}>
                        ⏳ Draft
                    </label>
                    <label>
                        <input type="radio" name="status" value="publish" {{ old('status', $article->status) == 'publish' ? 'checked' : '' }}>
                        ✅ Publish
                    </label>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">💾 Update Artikel</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline" style="color: var(--text); border-color: var(--border);">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('thumbnailPreview');
            const img = document.getElementById('previewImg');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
