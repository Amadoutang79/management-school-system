<x-app-layout>
    <x-slot name="header">
        <div class="frm-header">
            <div class="frm-header-title">
                <div class="frm-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="frm-title">{{ $title }}</h2>
                    <p class="frm-subtitle">Rédigez et configurez votre article de blog</p>
                </div>
            </div>
            <a href="{{ route('admin.blog.index') }}" class="frm-btn-ghost">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour
            </a>
        </div>
    </x-slot>

    <style>
        @keyframes frmFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes frmSpin { to { transform: rotate(360deg); } }

        .frm-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .frm-header-title { display: flex; align-items: center; gap: 1rem; }
        .frm-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(79,70,229,0.15);
        }
        .frm-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .frm-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .frm-btn-ghost {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #fff; color: #374151; border: 1px solid #d1d5db;
            padding: 0.6rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s ease;
        }
        .frm-btn-ghost:hover { background: #f9fafb; border-color: #9ca3af; transform: translateY(-1px); }

        /* Layout */
        .frm-layout { display: grid; grid-template-columns: 1fr; gap: 1.5rem; align-items: start; }
        @media (min-width: 1024px) { .frm-layout { grid-template-columns: 1fr 320px; } }

        /* Cards */
        .frm-card {
            background: #fff; border-radius: 0.85rem; padding: 1.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            animation: frmFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .frm-section-title {
            font-size: 1.05rem; font-weight: 700; color: #1f2937;
            margin: 0 0 1.25rem 0; padding-bottom: 0.75rem;
            border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; gap: 0.5rem;
        }
        .frm-section-title svg { color: #6366f1; }

        .frm-grid { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }

        /* Champs */
        .frm-field { display: flex; flex-direction: column; gap: 0.4rem; }
        .frm-label { font-size: 0.85rem; font-weight: 600; color: #374151; display: flex; justify-content: space-between; align-items: center; }
        .frm-label .req { color: #ef4444; }
        .frm-counter { font-size: 0.7rem; color: #9ca3af; font-variant-numeric: tabular-nums; }
        
        .frm-input, .frm-textarea, .frm-select {
            width: 100%; padding: 0.7rem 0.85rem;
            border: 1.5px solid #e5e7eb; border-radius: 0.5rem;
            font-size: 0.9rem; color: #111827; background: #fff;
            transition: all 0.25s ease; box-sizing: border-box; font-family: inherit;
        }
        .frm-textarea { min-height: 100px; resize: vertical; }
        .frm-input:focus, .frm-textarea:focus, .frm-select:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); transform: translateY(-1px); }
        .frm-input.has-error, .frm-textarea.has-error { border-color: #ef4444; }
        .frm-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.85rem center; background-size: 16px; padding-right: 2.5rem; }
        
        .frm-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.2rem; }

        /* Image Preview */
        .frm-image-preview {
            margin-top: 1rem; border-radius: 0.5rem; overflow: hidden;
            border: 1px dashed #d1d5db; background: #f9fafb; display: none;
            text-align: center; padding: 0.5rem;
        }
        .frm-image-preview img { max-width: 100%; max-height: 150px; object-fit: cover; border-radius: 0.4rem; }

        /* Status radio */
        .frm-status-group { display: flex; flex-direction: column; gap: 0.75rem; }
        .frm-status-option {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.85rem 1rem; border-radius: 0.5rem; border: 1.5px solid #e5e7eb;
            cursor: pointer; transition: all 0.2s ease; background: #fff;
        }
        .frm-status-option:hover { border-color: #c7d2fe; background: #faf5ff; }
        .frm-status-option input[type="radio"] { display: none; }
        .frm-status-icon { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .frm-status-option.draft .frm-status-icon { background: #fef3c7; color: #f59e0b; }
        .frm-status-option.published .frm-status-icon { background: #d1fae5; color: #10b981; }
        .frm-status-option.draft.active { border-color: #f59e0b; background: #fffbeb; box-shadow: 0 0 0 3px rgba(245,158,11,0.15); }
        .frm-status-option.published.active { border-color: #10b981; background: #ecfdf5; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
        .frm-status-title { font-weight: 700; color: #111827; font-size: 0.85rem; }
        .frm-status-desc { font-size: 0.75rem; color: #6b7280; margin-top: 2px; }

        /* Actions */
        .frm-actions { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem; animation: frmFadeUp 0.5s ease 0.2s both; }
        .frm-btn-cancel {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            background: #fff; color: #374151; border: 1.5px solid #e5e7eb;
            text-decoration: none; cursor: pointer; transition: all 0.2s;
        }
        .frm-btn-cancel:hover { background: #f9fafb; border-color: #d1d5db; transform: translateY(-1px); }
        .frm-btn-submit {
            display: inline-flex; align-items: center; gap: 0.5rem; justify-content: center;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s ease; min-width: 180px;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .frm-btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79,70,229,0.4); }
        .frm-btn-submit:disabled { opacity: 0.8; cursor: not-allowed; }
        .frm-spinner { display: none; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: frmSpin 0.6s linear infinite; }
        .frm-btn-submit.loading .frm-spinner { display: inline-block; }
        .frm-btn-submit.loading .frm-icon { display: none; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ $action }}" id="blogForm" novalidate>
                @csrf
                @if ($method !== 'POST') @method($method) @endif

                <div class="frm-layout">
                    {{-- Colonne principale --}}
                    <div>
                        <div class="frm-card">
                            <h3 class="frm-section-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Contenu de l'article
                            </h3>
                            
                            <div class="frm-grid">
                                <div class="frm-field">
                                    <label for="title" class="frm-label">
                                        <span>Titre <span class="req">*</span></span>
                                        <span class="frm-counter" id="titleCounter">0 / 255</span>
                                    </label>
                                    <input id="title" name="title" value="{{ old('title', $article->title) }}" required maxlength="255" class="frm-input @error('title') has-error @enderror" placeholder="Ex: Les bienfaits de la lecture">
                                    @error('title')<span class="frm-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="frm-field">
                                    <label for="slug" class="frm-label">
                                        Identifiant URL <span style="font-weight: 400; font-size: 0.75rem; color: #9ca3af;">(facultatif)</span>
                                    </label>
                                    <input id="slug" name="slug" value="{{ old('slug', $article->slug) }}" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" class="frm-input @error('slug') has-error @enderror" placeholder="genere-automatiquement">
                                    @error('slug')<span class="frm-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="frm-field">
                                    <label for="excerpt" class="frm-label">Résumé <span style="font-weight: 400; font-size: 0.75rem; color: #9ca3af;">(facultatif)</span></label>
                                    <textarea id="excerpt" name="excerpt" rows="3" class="frm-textarea @error('excerpt') has-error @enderror" placeholder="Bref résumé de l'article...">{{ old('excerpt', $article->excerpt) }}</textarea>
                                    @error('excerpt')<span class="frm-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="frm-field">
                                    <label for="body" class="frm-label">Contenu <span class="req">*</span></label>
                                    <textarea id="body" name="body" rows="12" required class="frm-textarea @error('body') has-error @enderror" placeholder="Rédigez votre article ici...">{{ old('body', $article->body) }}</textarea>
                                    @error('body')<span class="frm-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Colonne latérale (paramètres) --}}
                    <div>
                        <div class="frm-card">
                            <h3 class="frm-section-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Paramètres
                            </h3>

                            <div class="frm-grid">
                                <div class="frm-field">
                                    <label for="category" class="frm-label">Catégorie <span class="req">*</span></label>
                                    <input id="category" name="category" value="{{ old('category', $article->category) }}" required class="frm-input @error('category') has-error @enderror" placeholder="Ex: Pédagogie">
                                    @error('category')<span class="frm-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="frm-field">
                                    <label for="image_url" class="frm-label">Image (URL)</label>
                                    <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $article->image_url) }}" class="frm-input @error('image_url') has-error @enderror" placeholder="https://...">
                                    @error('image_url')<span class="frm-error">{{ $message }}</span>@enderror
                                    <div class="frm-image-preview" id="imagePreview">
                                        <img src="" alt="Aperçu" id="imagePreviewImg">
                                    </div>
                                </div>

                                <div class="frm-field">
                                    <label class="frm-label">Statut</label>
                                    <div class="frm-status-group">
                                        @php $currentStatus = old('status', $article->status ?? 'draft'); @endphp
                                        <label class="frm-status-option draft {{ $currentStatus === 'draft' ? 'active' : '' }}">
                                            <input type="radio" name="status" value="draft" @checked($currentStatus === 'draft')>
                                            <div class="frm-status-icon"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></div>
                                            <div>
                                                <div class="frm-status-title">Brouillon</div>
                                                <div class="frm-status-desc">Sauvegarde sans publier</div>
                                            </div>
                                        </label>
                                        <label class="frm-status-option published {{ $currentStatus === 'published' ? 'active' : '' }}">
                                            <input type="radio" name="status" value="published" @checked($currentStatus === 'published')>
                                            <div class="frm-status-icon"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                                            <div>
                                                <div class="frm-status-title">Publié</div>
                                                <div class="frm-status-desc">Visible sur le site</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="frm-field">
                                    <label for="published_at" class="frm-label">Date de publication</label>
                                    <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="frm-input @error('published_at') has-error @enderror">
                                    <span style="font-size: 0.7rem; color: #9ca3af; margin-top: 0.2rem;">Laissez vide pour publier immédiatement.</span>
                                    @error('published_at')<span class="frm-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="frm-actions">
                    <a href="{{ route('admin.blog.index') }}" class="frm-btn-cancel">Annuler</a>
                    <button type="submit" class="frm-btn-submit" id="submitBtn">
                        <svg class="frm-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="frm-spinner"></span>
                        <span class="frm-text">Enregistrer l'article</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('blogForm');
            const titleInput = document.getElementById('title');
            const titleCounter = document.getElementById('titleCounter');
            const imageUrlInput = document.getElementById('image_url');
            const imagePreview = document.getElementById('imagePreview');
            const imagePreviewImg = document.getElementById('imagePreviewImg');
            const submitBtn = document.getElementById('submitBtn');

            // 1. Compteur de titre
            titleInput.addEventListener('input', function() {
                const len = this.value.length;
                titleCounter.textContent = len + ' / 255';
                titleCounter.style.color = len > 230 ? '#ef4444' : (len > 200 ? '#f59e0b' : '#9ca3af');
            });

            // 2. Aperçu de l'image
            imageUrlInput.addEventListener('input', function() {
                const url = this.value.trim();
                if (url) {
                    imagePreviewImg.src = url;
                    imagePreview.style.display = 'block';
                    imagePreviewImg.onerror = function() {
                        imagePreview.style.display = 'none'; // Hide if invalid URL
                    };
                } else {
                    imagePreview.style.display = 'none';
                }
            });
            // Déclencher au chargement si une URL existe déjà
            if (imageUrlInput.value) imageUrlInput.dispatchEvent(new Event('input'));

            // 3. Gestion visuelle des boutons de statut
            form.querySelectorAll('.frm-status-option').forEach(label => {
                label.addEventListener('click', function() {
                    form.querySelectorAll('.frm-status-option').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    this.querySelector('input').checked = true;
                });
            });

            // 4. Animation de chargement
            form.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.querySelector('.frm-text').textContent = 'Enregistrement...';
            });
        });
    </script>
</x-app-layout>