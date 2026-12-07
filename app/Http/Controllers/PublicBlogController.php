<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicBlogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $articles = BlogArticle::publiclyVisible()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('blog.index', [
            'articles' => $articles,
            'categories' => BlogArticle::publiclyVisible()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'search' => $filters['search'] ?? '',
            'category' => $filters['category'] ?? '',
        ]);
    }

    public function show(BlogArticle $article): View
    {
        abort_unless($article->status === 'published' && $article->published_at?->lte(now()), 404);

        return view('blog.show', [
            'article' => $article,
            'recentArticles' => BlogArticle::publiclyVisible()
                ->whereKeyNot($article->id)
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
