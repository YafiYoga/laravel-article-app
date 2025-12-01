@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
    <h3>Edit Artikel</h3>
    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="title" class="form-label">Judul</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   id="title" value="{{ old('title', $article->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="image" class="form-label">Ganti Gambar (Opsional)</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        @if($article->image)
            <div class="mb-3">
                <img src="{{ asset('storage/'.$article->image) }}" alt="Gambar Artikel" width="200">
            </div>
        @endif
        
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                      id="deskripsi" rows="4" required>{{ old('deskripsi', $article->deskripsi) }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
