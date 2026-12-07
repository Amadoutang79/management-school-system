<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BlogArticleController extends Controller
{
    public function index(): View
    {
        return view('blog.admin-index', [
            'articles' => BlogArticle::with('author')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new BlogArticle());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;
        BlogArticle::create($data);

        return redirect()->route('admin.blog.index')->with('status', 'Article enregistré.');
    }

    public function edit(BlogArticle $article): View
    {
        return $this->form($article);
    }

    public function update(Request $request, BlogArticle $article): RedirectResponse
    {
        $article->update($this->validated($request, $article));

        return redirect()->route('admin.blog.index')->with('status', 'Article modifié.');
    }

    public function destroy(BlogArticle $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.blog.index')->with('status', 'Article supprimé.');
    }

    private function validated(Request $request, ?BlogArticle $article = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blog_articles')->ignore($article)],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:50000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date', 'required_if:status,published'],
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $slugQuery = BlogArticle::where('slug', $data['slug'])->when(
            $article,
            fn ($query) => $query->whereKeyNot($article->id)
        );

        if ($data['slug'] === '' || $slugQuery->exists()) {
            throw ValidationException::withMessages([
                'slug' => 'Ce titre ne permet pas de créer une adresse unique. Saisissez un identifiant différent.',
            ]);
        }

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    private function form(BlogArticle $article): View
    {
        return view('blog.form', [
            'article' => $article,
            'title' => $article->exists ? 'Modifier un article' : 'Rédiger un article',
            'action' => $article->exists ? route('admin.blog.update', $article) : route('admin.blog.store'),
            'method' => $article->exists ? 'PUT' : 'POST',
        ]);
    }
}
