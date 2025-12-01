@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('content')
    <div class="mb-3">
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Buat Artikel Baru</a>
    </div>

    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    
                    @if($article->image)
                        <img src="{{ asset('storage/'.$article->image) }}" class="card-img-top" alt="Gambar Artikel">
                    @else
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Placeholder">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">{{ Str::limit($article->deskripsi, 100) }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada artikel.</p>
        @endforelse
    </div>

    
    {{ $articles->links() }}
@endsection
