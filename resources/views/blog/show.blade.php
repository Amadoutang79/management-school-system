<x-public-layout :title="$article->title">
    <style>
        @keyframes showFadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .show-header { position: relative; background: #0f172a; overflow: hidden; }
        .show-header-content { position: relative; z-index: 10; padding: 5rem 1.25rem; text-align: center; }
        
        .show-cover {
            max-width: 800px; margin: -4rem auto 0; position: relative; z-index: 20;
            border-radius: 1rem; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            animation: showFadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .show-cover img { width: 100%; max-height: 400px; object-fit: cover; display: block; }
        
        .show-article-content {
            max-width: 800px; margin: 0 auto; padding: 3rem 1.25rem;
            font-size: 1.125rem; line-height: 1.8; color: #334155;
            white-space: pre-line;
            animation: showFadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }
        
        .show-article-content p { margin-bottom: 1.5rem; }
        
        .show-next {
            max-width: 800px; margin: 0 auto; padding: 2rem 1.25rem 4rem;
            border-top: 1px solid #e2e8f0;
            animation: showFadeUp 0.6s ease 0.3s both;
        }
        .show-next-title { font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0 0 1.5rem; }
        .show-next-grid { display: grid; grid-template-columns: 1fr; gap: 1rem; }
        @media (min-width: 640px) { .show-next-grid { grid-template-columns: 1fr 1fr; } }
        
        .show-next-card {
            display: flex; flex-direction: column; padding: 1.25rem;
            background: #f8fafc; border-radius: 0.75rem; border: 1px solid #e2e8f0;
            text-decoration: none; transition: all 0.2s;
        }
        .show-next-card:hover { background: #f1f5f9; border-color: #c7d2fe; transform: translateY(-2px); }
        .show-next-card span { font-size: 0.75rem; font-weight: 600; color: #4f46e5; text-transform: uppercase; margin-bottom: 0.5rem; }
        .show-next-card h3 { font-size: 1rem; font-weight: 600; color: #0f172a; margin: 0; line-height: 1.4; }
    </style>

    <article>
        <header class="show-header">
            <div class="show-header-content">
                <a href="{{ route('blog.index') }}" style="color: #818cf8; font-size: 0.875rem; font-weight: 600; text-decoration: none;">← Tous les articles</a>
                
                <div style="margin-top: 1.5rem; display: flex; justify-content: center; align-items: center; gap: 1rem; font-size: 0.875rem; color: #94a3b8;">
                    <span style="background: rgba(129,140,248,0.15); color: #a5b4fc; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 600;">{{ $article->category }}</span>
                    <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->format('d/m/Y') }}</time>
                </div>
                
                <h1 style="margin-top: 1.5rem; font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; color: #fff; line-height: 1.2;">{{ $article->title }}</h1>
                
                @if ($article->excerpt)
                    <p style="margin-top: 1.5rem; font-size: 1.125rem; color: #cbd5e1; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">{{ $article->excerpt }}</p>
                @endif
            </div>
        </header>

        @if ($article->image_url)
            <div class="show-cover">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}">
            </div>
        @endif

        <div class="show-article-content">
            {!! nl2br(e($article->body)) !!}
        </div>

        @if ($recentArticles->isNotEmpty())
            <aside class="show-next">
                <h2 class="show-next-title">À lire aussi</h2>
                <div class="show-next-grid">
                    @foreach ($recentArticles as $recent)
                        <a href="{{ route('blog.show', $recent->slug) }}" class="show-next-card">
                            <span>{{ $recent->category }}</span>
                            <h3>{{ $recent->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </aside>
        @endif
    </article>
</x-public-layout>