<x-app-layout>
    <x-slot name="header">
        <div class="adm-header">
            <div class="adm-header-title">
                <div class="adm-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="adm-title">Gestion du blog</h2>
                    <p class="adm-subtitle">Rédigez et gérez les articles de votre établissement</p>
                </div>
            </div>
            <a href="{{ route('admin.blog.create') }}" class="adm-btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Rédiger un article
            </a>
        </div>
    </x-slot>

    @php
        $total = $articles->total() ?? count($articles);
        $published = $articles->where('status', 'published')->count() ?? 0;
        $drafts = $articles->where('status', 'draft')->count() ?? 0;
    @endphp

    <style>
        @keyframes admFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .adm-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .adm-header-title { display: flex; align-items: center; gap: 1rem; }
        .adm-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(79,70,229,0.15);
        }
        .adm-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .adm-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .adm-btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.65rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            text-decoration: none; border: none; cursor: pointer;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3); transition: all 0.2s ease;
        }
        .adm-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(79,70,229,0.4); }

        /* KPIs */
        .adm-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .adm-kpi {
            background: #fff; border-radius: 0.75rem; padding: 1.25rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 1rem;
            animation: admFadeUp 0.4s ease both;
        }
        .adm-kpi:nth-child(1) { animation-delay: 0.05s; }
        .adm-kpi:nth-child(2) { animation-delay: 0.1s; }
        .adm-kpi:nth-child(3) { animation-delay: 0.15s; }
        
        .adm-kpi-icon { width: 42px; height: 42px; border-radius: 0.6rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .adm-kpi-label { font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.2rem; }
        .adm-kpi-value { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; line-height: 1; }

        /* Barre d'outils */
        .adm-toolbar {
            display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;
            background: #fff; padding: 1rem; border-radius: 0.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            animation: admFadeUp 0.4s ease 0.2s both;
        }
        .adm-search { flex: 1; min-width: 250px; position: relative; }
        .adm-search input {
            width: 100%; padding: 0.65rem 1rem 0.65rem 2.5rem; border: 1px solid #d1d5db;
            border-radius: 0.5rem; font-size: 0.875rem; color: #111827; transition: all 0.2s;
        }
        .adm-search input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .adm-search svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); color: #9ca3af; }

        /* Tableau */
        .adm-card {
            background: #fff; border-radius: 0.75rem; overflow: hidden;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            animation: admFadeUp 0.5s ease 0.25s both;
        }
        .adm-table-wrap { overflow-x: auto; max-height: 65vh; }
        .adm-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        .adm-table thead th {
            position: sticky; top: 0; z-index: 10; background: #f8fafc;
            padding: 0.85rem 1.5rem; text-align: left;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            color: #64748b; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0;
        }
        
        .adm-table tbody tr {
            border-bottom: 1px solid #f1f5f9; transition: all 0.2s;
            opacity: 0; animation: admFadeUp 0.4s ease forwards;
        }
        .adm-table tbody tr:hover { background: #f8fafc; }
        .adm-table tbody td { padding: 1rem 1.5rem; font-size: 0.875rem; color: #334155; vertical-align: middle; }

        /* Badges */
        .adm-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 600;
        }
        .adm-badge-published { background: #d1fae5; color: #065f46; }
        .adm-badge-draft { background: #fef3c7; color: #92400e; }
        .adm-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
        .adm-badge-published .adm-badge-dot { background: #10b981; }
        .adm-badge-draft .adm-badge-dot { background: #f59e0b; }

        /* Actions */
        .adm-actions { display: flex; justify-content: flex-end; gap: 0.5rem; }
        .adm-btn-action {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.4rem 0.75rem; border-radius: 0.4rem; font-size: 0.8rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s; border: none; cursor: pointer;
        }
        .adm-btn-view { background: #eff6ff; color: #2563eb; }
        .adm-btn-view:hover { background: #dbeafe; color: #1e40af; }
        .adm-btn-edit { background: #eef2ff; color: #4f46e5; }
        .adm-btn-edit:hover { background: #e0e7ff; color: #3730a3; }
        .adm-btn-delete { background: #fef2f2; color: #dc2626; }
        .adm-btn-delete:hover { background: #fee2e2; color: #991b1b; }

        /* Empty */
        .adm-empty { padding: 4rem 2rem; text-align: center; }
        .adm-empty svg { color: #cbd5e1; margin-bottom: 1rem; }
        .adm-empty h3 { font-size: 1.1rem; font-weight: 600; color: #374151; margin: 0 0 0.5rem; }
        .adm-empty p { color: #6b7280; margin-bottom: 1.5rem; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            
            @if (session('status'))
                <div style="background: #ecfdf5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #10b981; display: flex; align-items: center; gap: 0.5rem; animation: admFadeUp 0.4s ease both;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #ef4444; animation: admFadeUp 0.4s ease both;">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- KPIs --}}
            <div class="adm-kpis">
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #f3f4f6; color: #4b5563;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">Total articles</p>
                        <p class="adm-kpi-value">{{ $total }}</p>
                    </div>
                </div>
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #ecfdf5; color: #10b981;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">Publiés</p>
                        <p class="adm-kpi-value">{{ $published }}</p>
                    </div>
                </div>
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #fef3c7; color: #f59e0b;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">Brouillons</p>
                        <p class="adm-kpi-value">{{ $drafts }}</p>
                    </div>
                </div>
            </div>

            {{-- Barre d'outils --}}
            <div class="adm-toolbar">
                <div class="adm-search">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="searchInput" placeholder="Rechercher un article...">
                </div>
            </div>

            {{-- Tableau --}}
            <div class="adm-card">
                <div class="adm-table-wrap">
                    <table class="adm-table" id="blogTable">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Catégorie</th>
                                <th>Auteur</th>
                                <th>Publication</th>
                                <th>Statut</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($articles as $i => $article)
                                <tr class="adm-row" style="animation-delay: {{ min(0.5, $i * 0.03) }}s;">
                                    <td>
                                        <div style="font-weight: 600; color: #111827;">{{ $article->title }}</div>
                                    </td>
                                    <td>
                                        <span style="background: #f1f5f9; padding: 0.2rem 0.6rem; border-radius: 0.3rem; font-size: 0.8rem; font-weight: 500;">
                                            {{ $article->category }}
                                        </span>
                                    </td>
                                    <td>{{ $article->author?->name ?? 'Compte supprimé' }}</td>
                                    <td style="color: #6b7280;">{{ $article->published_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td>
                                        @if($article->status === 'published')
                                            <span class="adm-badge adm-badge-published"><span class="adm-badge-dot"></span> Publié</span>
                                        @else
                                            <span class="adm-badge adm-badge-draft"><span class="adm-badge-dot"></span> Brouillon</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="adm-actions">
                                            @if ($article->status === 'published' && $article->published_at?->lte(now()))
                                                <a href="{{ route('blog.show', $article->slug) }}" class="adm-btn-action adm-btn-view" title="Voir">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Voir
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.blog.edit', $article) }}" class="adm-btn-action adm-btn-edit" title="Modifier">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Modifier
                                            </a>
                                            <form method="POST" action="{{ route('admin.blog.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="adm-btn-action adm-btn-delete" title="Supprimer">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="adm-empty">
                                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                            <h3>Aucun article</h3>
                                            <p>Commencez par rédiger le premier article du blog.</p>
                                            <a href="{{ route('admin.blog.create') }}" class="adm-btn-primary" style="display: inline-flex;">Rédiger un article</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div id="noResults" style="display: none; padding: 2rem; text-align: center; color: #6b7280;">
                    Aucun article ne correspond à votre recherche.
                </div>
                @if ($articles->hasPages())
                    <div style="padding: 1rem 1.5rem; border-top: 1px solid #e5e7eb;">{{ $articles->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const rows = document.querySelectorAll('.adm-row');
            const noResults = document.getElementById('noResults');

            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(query)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                noResults.style.display = (visibleCount === 0 && rows.length > 0) ? 'block' : 'none';
            });
        });
    </script>
</x-app-layout>