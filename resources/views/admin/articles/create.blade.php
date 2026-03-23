@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page-title', 'Tambah Artikel Baru')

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

        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Judul Artikel</label>
                <input type="text" id="title" name="title" class="form-control"
                       placeholder="Masukkan judul artikel" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="category">Kategori</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Umum" {{ old('category') == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Akademik" {{ old('category') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="Kegiatan" {{ old('category') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                    <option value="Prestasi" {{ old('category') == 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                    <option value="PPDB" {{ old('category') == 'PPDB' ? 'selected' : '' }}>PPDB</option>
                    <option value="Fasilitas" {{ old('category') == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                </select>
            </div>

            <div class="form-group">
                <label for="thumbnail">Thumbnail</label>
                <input type="file" id="thumbnail" name="thumbnail" class="form-control" accept="image/*"
                       onchange="previewImage(event)">
                <div class="thumbnail-preview" id="thumbnailPreview" style="display: none;">
                    <img id="previewImg" src="" alt="Preview">
                </div>
            </div>

            <div class="form-group">
                <label for="content">Konten Artikel</label>
                <textarea id="content" name="content" class="form-control"
                          placeholder="Tulis isi artikel disini..." required>{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <div class="form-radio-group">
                    <label>
                        <input type="radio" name="status" value="draft" {{ old('status', 'draft') == 'draft' ? 'checked' : '' }}>
                        ⏳ Draft
                    </label>
                    <label>
                        <input type="radio" name="status" value="publish" {{ old('status') == 'publish' ? 'checked' : '' }}>
                        ✅ Publish
                    </label>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">💾 Simpan Artikel</button>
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
