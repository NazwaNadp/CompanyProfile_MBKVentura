<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::latest();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        $articles = $query->paginate(10)->withQueryString();
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(ArticleRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = session('admin_id');
        $data['slug'] = Article::generateUniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? now()->toDateString();

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'articles');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article)
    {
        $data = $request->validated();
        $data['slug'] = Article::generateUniqueSlug($data['title'], $article->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $this->deleteImage($article->image, 'articles');
            $data['image'] = $this->uploadImage($request->file('image'), 'articles');
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->deleteImage($article->image, 'articles');
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $query = Article::latest();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        $articles = $query->get();

        $pdf = Pdf::loadView('admin.articles.pdf', compact('articles'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-artikel-'.now()->format('Y-m-d').'.pdf');
    }

    private function uploadImage($file, string $folder): string
    {
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/'.$folder), $name);
        return $name;
    }

    private function deleteImage(?string $filename, string $folder): void
    {
        if ($filename) {
            $path = public_path('uploads/'.$folder.'/'.$filename);
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
