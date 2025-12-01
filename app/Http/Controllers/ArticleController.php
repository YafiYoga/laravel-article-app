<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Tampilkan daftar artikel
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('articles.index', compact('articles'));
    }

    // Tampilkan form create artikel
    public function create()
    {
        return view('articles.create');
    }

    // Simpan artikel baru
    public function store(StoreArticleRequest $request)
    {
        // Validasi sudah ditangani oleh StoreArticleRequest
        $data = $request->validated();

        // Handle upload gambar
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $data['image'] = $path;
        }

        // Generate slug unik
        $slug = Str::slug($data['title']);
        // Tambahkan random string jika slug sudah ada
        if (Article::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . Str::random(5);
        }
        $data['slug'] = $slug;

        Article::create($data);
        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil dibuat.');
    }

    // Tampilkan form edit artikel
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    // Update artikel
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $data = $request->validated();

        // Handle upload gambar jika diupdate
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada (opsional)
            // Storage::disk('public')->delete($article->image);

            $path = $request->file('image')->store('images', 'public');
            $data['image'] = $path;
        }

        // Regenerate slug jika title berubah
        if (isset($data['title']) && $data['title'] !== $article->title) {
            $slug = Str::slug($data['title']);
            if (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = $slug . '-' . Str::random(5);
            }
            $data['slug'] = $slug;
        }

        $article->update($data);
        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil diupdate.');
    }

    // Hapus artikel
    public function destroy(Article $article)
    {
        // Hapus gambar dari storage jika ada (opsional)
        // Storage::disk('public')->delete($article->image);

        $article->delete();
        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil dihapus.');
    }
}
