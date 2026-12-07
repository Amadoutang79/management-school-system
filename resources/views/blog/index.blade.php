<x-public-layout title="Blog">
    <section class="bg-slate-950 px-5 py-16 text-white sm:px-8 sm:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/20 to-slate-900/0"></div>
        <div class="mx-auto max-w-7xl relative z-10">
            <a href="{{ route('home') }}#blog" class="text-sm font-medium text-indigo-300 hover:text-white transition-colors">← Accueil</a>
            <p class="mt-8 text-sm font-bold uppercase tracking-[0.16em] text-indigo-300">Actualités et conseils</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-5xl">Le blog de Management School System</h1>
            <p class="mt-4 max-w-2xl leading-7 text-slate-300">Des ressources et des nouvelles autour de la gestion scolaire et de la vie des établissements.</p>
        </div>
    </section>

    <style>
        @keyframes pubFadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .pub-search-bar {
            display: grid; grid-template-columns: 1fr; gap: 1rem;
            background: #fff; padding: 1.25rem; border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.01);
            border: 1px solid #e2e8f0; margin-top: -2rem; position: relative; z-index: 20;
            animation: pubFadeUp 0.5s ease both;
        }
        @media (min-width: 640px) { .pub-search-bar { grid-template-columns: 1fr 240px auto; align-items: center; } }
        
        .pub-input {
            width: 100%; padding: 0.75rem 1rem; border: 1px solid #cbd5e1; border-radius: 0.5rem;
            font-size: 0.9rem; color: #0f172a; transition: all 0.2s; background: #f8fafc;
        }
        .pub-input:focus { outline: none; border-color: #6366f1; background: #fff; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        
        .pub-btn-search {
            background: #4f46e5; color: #fff; padding: 0.75rem 1.5rem; border-radius: 0.5rem;
            font-size: 0.9rem; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s;
        }
        .pub-btn-search:hover { background: #4338ca; transform: translateY(-1px); }

        /* Grille */
        .pub-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media (min-width: 768px) { .pub-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1024px) { .pub-grid { grid-template-columns: repeat(3, 1fr); } }

        /* Carte Article */
        .pub-card {
            background: #fff; border-radius: 1rem; overflow: hidden;
            border: 1px solid #e2e8f0; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex; flex-direction: column; height: 100%;
            animation: pubFadeUp 0.5s ease both;
        }
        .pub-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); border-color: #c7d2fe; }
        
        .pub-card-image {
            height: 200px; width: 100%; overflow: hidden; position: relative;
        }
        .pub-card-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .pub-card:hover .pub-card-image img { transform: scale(1.05); }
        
        .pub-card-fallback {
            height: 100%; width: 100%; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #e0e7ff, #f3e8ff); color: #818cf8;
            font-size: 4rem; font-weight: 800;
        }

        .pub-card-body { padding: 1.5rem; display: flex; flex-direction: column; flex: 1; }
        .pub-card-meta { display: flex; align-items: center; justify-content: space-between; gap: 1rem; font-size: 0.75rem; color: #64748b; margin-bottom: 1rem; }
        .pub-badge-category { background: #eef2ff; color: #4f46e5; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 600; }
        
        .pub-card-title { font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0 0 0.75rem; line-height: 1.4; }
        .pub-card-title a:hover { color: #4f46e5; }
        
        .pub-card-excerpt { font-size: 0.9rem; color: #475569; line-height: 1.6; margin: 0 0 1.5rem; flex: 1; 
            display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        
        .pub-card-link { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; font-weight: 600; color: #4f46e5; text-decoration: none; transition: gap 0.2s; margin-top: auto; }
        .pub-card-link:hover { gap: 0.75rem; }

        /* Empty state */
        .pub-empty { grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: #f8fafc; border-radius: 1rem; border: 2px dashed #cbd5e1; }
        .pub-empty h2 { font-size: 1.25rem; font-weight: 700; color: #334155; margin-bottom: 0.5rem; }
        .pub-empty p { color: #64748b; margin-bottom: 1.5rem; }
    </style>

    <main class="mx-auto max-w-7xl px-5 pb-16 sm:px-8">
        {{-- Barre de recherche flottante --}}
        <form method="GET" action="{{ route('blog.index') }}" class="pub-search-bar">
            <div>
                <label class="sr-only" for="search">Rechercher un article</label>
                <input id="search" name="search" value="{{ $search }}" placeholder="Rechercher un article..." class="pub-input">
            </div>
            <div>
                <label class="sr-only" for="category">Catégorie</label>
                <select id="category" name="category" class="pub-input">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $option)
                        <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="pub-btn-search">Rechercher</button>
        </form>

        {{-- Grille des articles --}}
        <div class="pub-grid mt-8">
            @forelse ($articles as $i => $article)
                <article class="pub-card" style="animation-delay: {{ min(0.5, $i * 0.05) }}s;">
                    <div class="pub-card-image">
                        @if ($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        @else
                            <div class="pub-card-fallback">{{ mb_substr($article->title, 0, 1) }}</div>
                        @endif
                    </div>
                    <div class="pub-card-body">
                        <div class="pub-card-meta">
                            <span class="pub-badge-category">{{ $article->category }}</span>
                            <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->format('d/m/Y') }}</time>
                        </div>
                        <h2 class="pub-card-title"><a href="{{ route('blog.show', $article->slug) }}" style="text-decoration: none; color: inherit;">{{ $article->title }}</a></h2>
                        <p class="pub-card-excerpt">{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 150) }}</p>
                        <a href="{{ route('blog.show', $article->slug) }}" class="pub-card-link">
                            Lire l'article <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="pub-empty">
                    <h2>Aucun article trouvé</h2>
                    <p>Essayez une autre recherche ou revenez plus tard.</p>
                    @if ($search || $category)
                        <a href="{{ route('blog.index') }}" style="display: inline-block; background: #4f46e5; color: #fff; padding: 0.6rem 1.25rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none;">Effacer les filtres</a>
                    @endif
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $articles->links() }}
        </div>
    </main>
</x-public-layout>