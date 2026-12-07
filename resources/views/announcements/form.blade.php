<x-app-layout>
    <x-slot name="header">
        <div class="anc-header">
            <div class="anc-header-title">
                <div class="anc-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="anc-title">{{ $title }}</h2>
                    <p class="anc-subtitle">Rédigez et configurez votre communication</p>
                </div>
            </div>
            <a href="{{ route('announcements.index') }}" class="anc-btn-ghost">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour
            </a>
        </div>
    </x-slot>

    <style>
        @keyframes ancFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes ancSpin { to { transform: rotate(360deg); } }
        @keyframes ancPulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }

        /* Header */
        .anc-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .anc-header-title { display: flex; align-items: center; gap: 1rem; }
        .anc-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(79,70,229,0.15);
        }
        .anc-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .anc-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .anc-btn-ghost {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #fff; color: #374151; border: 1px solid #d1d5db;
            padding: 0.6rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s ease;
        }
        .anc-btn-ghost:hover { background: #f9fafb; border-color: #9ca3af; transform: translateY(-1px); }

        /* Barre de progression */
        .anc-progress-wrap {
            position: sticky; top: 0; z-index: 20;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
            padding: 0.85rem 1.25rem; margin-bottom: 1.5rem;
            border-radius: 0.75rem; border: 1px solid #e5e7eb;
            display: flex; align-items: center; gap: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            animation: ancFadeUp 0.4s ease both;
        }
        .anc-progress-label { font-size: 0.75rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap; }
        .anc-progress-track { flex: 1; height: 8px; background: #f3f4f6; border-radius: 999px; overflow: hidden; }
        .anc-progress-bar { height: 100%; background: linear-gradient(90deg, #4f46e5, #7c3aed); border-radius: 999px; transition: width 0.5s cubic-bezier(0.16,1,0.3,1); width: 0%; }
        .anc-progress-pct { font-size: 0.85rem; font-weight: 800; color: #4f46e5; min-width: 3ch; text-align: right; }

        /* Cartes */
        .anc-card {
            background: #fff; border-radius: 0.85rem; padding: 1.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            animation: ancFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anc-card:nth-of-type(1) { animation-delay: 0.05s; }
        .anc-card:nth-of-type(2) { animation-delay: 0.1s; }

        .anc-section-header {
            display: flex; align-items: center; gap: 0.75rem;
            padding-bottom: 1rem; margin-bottom: 1.25rem;
            border-bottom: 1px solid #f3f4f6;
        }
        .anc-section-icon {
            width: 42px; height: 42px; border-radius: 0.6rem;
            display: flex; align-items: center; justify-content: center;
        }
        .anc-section-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; margin: 0; }
        .anc-section-desc { font-size: 0.8rem; color: #6b7280; margin: 0.15rem 0 0; }

        .anc-grid { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
        @media (min-width: 640px) { .anc-grid { grid-template-columns: 1fr 1fr; } .anc-col-span-2 { grid-column: span 2; } }

        /* Champs */
        .anc-field { display: flex; flex-direction: column; gap: 0.4rem; }
        .anc-label { font-size: 0.85rem; font-weight: 600; color: #374151; display: flex; align-items: center; justify-content: space-between; }
        .anc-label .req { color: #ef4444; }
        .anc-counter { font-size: 0.7rem; color: #9ca3af; font-variant-numeric: tabular-nums; }
        
        .anc-input-wrap { position: relative; }
        .anc-input-icon { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; transition: color 0.2s; }
        .anc-input, .anc-select, .anc-textarea {
            width: 100%; padding: 0.7rem 0.85rem 0.7rem 2.6rem;
            border: 1.5px solid #e5e7eb; border-radius: 0.5rem;
            font-size: 0.9rem; color: #111827; background: #fff;
            transition: all 0.25s ease; box-sizing: border-box; font-family: inherit;
        }
        .anc-textarea { padding-left: 0.85rem; min-height: 120px; resize: vertical; }
        .anc-input:focus, .anc-select:focus, .anc-textarea:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); transform: translateY(-1px); }
        .anc-input:focus + .anc-input-icon { color: #6366f1; }
        .anc-input.has-error, .anc-select.has-error, .anc-textarea.has-error { border-color: #ef4444; }
        
        .anc-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.85rem center; background-size: 16px; padding-right: 2.5rem; }
        .anc-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.2rem; }

        /* Statut Cartes */
        .anc-status-group { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .anc-status-option {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 1rem; border-radius: 0.6rem; border: 1.5px solid #e5e7eb;
            cursor: pointer; transition: all 0.2s ease; background: #fff;
        }
        .anc-status-option:hover { border-color: #c7d2fe; background: #faf5ff; }
        .anc-status-option input[type="radio"] { display: none; }
        .anc-status-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .anc-status-option.draft .anc-status-icon { background: #fef3c7; color: #f59e0b; }
        .anc-status-option.published .anc-status-icon { background: #d1fae5; color: #10b981; }
        .anc-status-option.draft.active { border-color: #f59e0b; background: #fffbeb; box-shadow: 0 0 0 3px rgba(245,158,11,0.15); }
        .anc-status-option.published.active { border-color: #10b981; background: #ecfdf5; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
        .anc-status-title { font-weight: 700; color: #111827; font-size: 0.9rem; }
        .anc-status-desc { font-size: 0.75rem; color: #6b7280; margin-top: 2px; }

        /* Actions */
        .anc-actions { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem; animation: ancFadeUp 0.5s ease 0.15s both; }
        .anc-btn-cancel {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            background: #fff; color: #374151; border: 1.5px solid #e5e7eb;
            text-decoration: none; cursor: pointer; transition: all 0.2s;
        }
        .anc-btn-cancel:hover { background: #f9fafb; border-color: #d1d5db; transform: translateY(-1px); }
        .anc-btn-submit {
            display: inline-flex; align-items: center; gap: 0.5rem; justify-content: center;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s ease; min-width: 180px;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .anc-btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79,70,229,0.4); }
        .anc-btn-submit:disabled { opacity: 0.8; cursor: not-allowed; }
        .anc-spinner { display: none; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: ancSpin 0.6s linear infinite; }
        .anc-btn-submit.loading .anc-spinner { display: inline-block; }
        .anc-btn-submit.loading .anc-icon { display: none; }

        /* Carte d'envoi email */
        .anc-email-card {
            background: linear-gradient(135deg, #eff6ff, #e0e7ff);
            border: 1px solid #bfdbfe; border-radius: 0.85rem; padding: 1.5rem;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
            animation: ancFadeUp 0.5s ease 0.2s both;
        }
        .anc-email-title { font-size: 1rem; font-weight: 700; color: #1e3a8a; margin: 0 0 0.25rem; display: flex; align-items: center; gap: 0.5rem; }
        .anc-email-desc { font-size: 0.85rem; color: #3b82f6; margin: 0; }
        .anc-btn-email {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #2563eb; color: #fff; padding: 0.65rem 1.25rem;
            border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; border: none; cursor: pointer;
            box-shadow: 0 4px 12px rgba(37,99,235,0.3); transition: all 0.2s;
        }
        .anc-btn-email:hover { background: #1d4ed8; transform: translateY(-1px); }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            
            {{-- Barre de progression --}}
            <div class="anc-progress-wrap">
                <span class="anc-progress-label">Complétion</span>
                <div class="anc-progress-track">
                    <div class="anc-progress-bar" id="ancProgressBar"></div>
                </div>
                <span class="anc-progress-pct" id="ancProgressPct">0%</span>
            </div>

            <form method="POST" action="{{ $action }}" id="announcementForm" novalidate>
                @csrf
                @if ($method !== 'POST') @method($method) @endif

                {{-- SECTION 1 : CONTENU --}}
                <div class="anc-card">
                    <div class="anc-section-header">
                        <div class="anc-section-icon" style="background: #eef2ff; color: #4f46e5;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h3 class="anc-section-title">Contenu de l'annonce</h3>
                            <p class="anc-section-desc">Rédigez le message que vous souhaitez diffuser</p>
                        </div>
                    </div>

                    <div class="anc-grid">
                        <div class="anc-field anc-col-span-2">
                            <label for="title" class="anc-label">
                                <span>Titre de l'annonce <span class="req">*</span></span>
                                <span class="anc-counter" id="titleCounter">0 / 255</span>
                            </label>
                            <div class="anc-input-wrap">
                                <input id="title" name="title" value="{{ old('title', $announcement->title) }}" required maxlength="255" class="anc-input @error('title') has-error @enderror" placeholder="Ex: Réunion de parents d'élèves">
                                <svg class="anc-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            @error('title')<span class="anc-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="anc-field anc-col-span-2">
                            <label for="body" class="anc-label">Message <span class="req">*</span></label>
                            <textarea id="body" name="body" rows="6" required class="anc-textarea @error('body') has-error @enderror" placeholder="Détaillez votre annonce ici...">{{ old('body', $announcement->body) }}</textarea>
                            @error('body')<span class="anc-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 2 : DIFFUSION --}}
                <div class="anc-card">
                    <div class="anc-section-header">
                        <div class="anc-section-icon" style="background: #fdf2f8; color: #db2777;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="anc-section-title">Paramètres de diffusion</h3>
                            <p class="anc-section-desc">Définissez à qui et quand cette annonce sera visible</p>
                        </div>
                    </div>

                    <div class="anc-grid">
                        <div class="anc-field">
                            <label for="audience" class="anc-label">Destinataires <span class="req">*</span></label>
                            <div class="anc-input-wrap">
                                <select id="audience" name="audience" required class="anc-select @error('audience') has-error @enderror">
                                    @foreach (\App\Models\Announcement::AUDIENCES as $key => $label)
                                        <option value="{{ $key }}" @selected(old('audience', $announcement->audience ?? 'all') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <svg class="anc-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            @error('audience')<span class="anc-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="anc-field">
                            <label for="publish_at" class="anc-label">Date de publication prévue</label>
                            <div class="anc-input-wrap">
                                <input id="publish_at" name="publish_at" type="datetime-local" value="{{ old('publish_at', $announcement->publish_at?->format('Y-m-d\TH:i')) }}" class="anc-input @error('publish_at') has-error @enderror">
                                <svg class="anc-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            @error('publish_at')<span class="anc-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="anc-field anc-col-span-2">
                            <label class="anc-label">Statut de l'annonce <span class="req">*</span></label>
                            <div class="anc-status-group">
                                @php $currentStatus = old('status', $announcement->status ?? 'draft'); @endphp
                                
                                <label class="anc-status-option draft {{ $currentStatus === 'draft' ? 'active' : '' }}">
                                    <input type="radio" name="status" value="draft" @checked($currentStatus === 'draft')>
                                    <div class="anc-status-icon">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </div>
                                    <div>
                                        <div class="anc-status-title">Brouillon</div>
                                        <div class="anc-status-desc">Enregistrer sans publier</div>
                                    </div>
                                </label>

                                <label class="anc-status-option published {{ $currentStatus === 'published' ? 'active' : '' }}">
                                    <input type="radio" name="status" value="published" @checked($currentStatus === 'published')>
                                    <div class="anc-status-icon">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <div class="anc-status-title">Publiée</div>
                                        <div class="anc-status-desc">Visible immédiatement</div>
                                    </div>
                                </label>
                            </div>
                            @error('status')<span class="anc-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- BOUTONS D'ACTION --}}
                <div class="anc-actions">
                    <a href="{{ route('announcements.index') }}" class="anc-btn-cancel">Annuler</a>
                    <button type="submit" class="anc-btn-submit" id="submitBtn">
                        <svg class="anc-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="anc-spinner"></span>
                        <span class="anc-text">Enregistrer l'annonce</span>
                    </button>
                </div>
            </form>

            {{-- BOUTON D'ENVOI PAR EMAIL (Conditionnel) --}}
            @if ($announcement->exists && $announcement->status === 'published')
                <div class="anc-email-card">
                    <div>
                        <h4 class="anc-email-title">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Notification par courriel
                        </h4>
                        <p class="anc-email-desc">Envoyez cette annonce aux destinataires par e-mail. <strong>{{ $deliveryCount }} envoi(s)</strong> effectué(s).</p>
                    </div>
                    <form method="POST" action="{{ route('announcements.send', $announcement) }}" onsubmit="return confirm('Envoyer cette annonce par courriel aux destinataires sélectionnés ?')">
                        @csrf
                        <button type="submit" class="anc-btn-email">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Envoyer maintenant
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('announcementForm');
            const titleInput = document.getElementById('title');
            const counter = document.getElementById('titleCounter');
            const progressBar = document.getElementById('ancProgressBar');
            const progressPct = document.getElementById('ancProgressPct');
            const submitBtn = document.getElementById('submitBtn');
            const requiredInputs = form.querySelectorAll('[required]');

            // 1. Compteur de caractères pour le titre
            titleInput.addEventListener('input', function() {
                const len = this.value.length;
                counter.textContent = len + ' / 255';
                counter.style.color = len > 230 ? '#ef4444' : (len > 200 ? '#f59e0b' : '#9ca3af');
            });

            // 2. Progression du formulaire
            function updateProgress() {
                let filled = 0;
                requiredInputs.forEach(input => {
                    if (input.type === 'radio') {
                        if (form.querySelector(`input[name="${input.name}"]:checked`)) filled++;
                    } else if (input.value.trim() !== '') {
                        filled++;
                    }
                });
                
                // Éviter de compter deux fois les boutons radio du même groupe
                const uniqueNames = new Set(Array.from(requiredInputs).map(i => i.name));
                const total = uniqueNames.size;
                
                // Recalculer "filled" en fonction des noms uniques
                let uniqueFilled = 0;
                uniqueNames.forEach(name => {
                    const els = form.querySelectorAll(`[name="${name}"]`);
                    let ok = false;
                    els.forEach(el => {
                        if (el.type === 'radio' && el.checked) ok = true;
                        else if (el.value && el.value.trim() !== '') ok = true;
                    });
                    if (ok) uniqueFilled++;
                });

                const pct = Math.round((uniqueFilled / total) * 100);
                progressBar.style.width = pct + '%';
                progressPct.textContent = pct + '%';
            }

            form.addEventListener('input', updateProgress);
            form.addEventListener('change', updateProgress);

            // 3. Gestion visuelle des boutons radio (Statut)
            form.querySelectorAll('.anc-status-option').forEach(label => {
                label.addEventListener('click', function() {
                    form.querySelectorAll('.anc-status-option').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    this.querySelector('input').checked = true;
                });
            });

            // 4. Animation de chargement au submit
            form.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.querySelector('.anc-text').textContent = 'Enregistrement...';
            });

            // Initialisation
            updateProgress();
            if (titleInput.value.length > 0) {
                titleInput.dispatchEvent(new Event('input'));
            }
        });
    </script>
</x-app-layout>