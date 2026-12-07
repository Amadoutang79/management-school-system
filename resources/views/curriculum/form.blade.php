<x-app-layout>
    <x-slot name="header">
        <div class="cf-header">
            <div>
                <nav class="cf-breadcrumb">
                    <a href="{{ route('curriculum.index') }}">Programmes</a>
                    <span>›</span>
                    <span class="current">{{ $title }}</span>
                </nav>
                <h2 class="cf-title">{{ $title }}</h2>
                <p class="cf-subtitle">
                    Les champs marqués <span style="color:#ef4444;font-weight:700;">*</span> sont obligatoires
                </p>
            </div>
            <div class="cf-header-actions">
                <button type="button" class="cf-btn-ghost" id="cf-reset" title="Réinitialiser">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="cf-btn-label">Réinitialiser</span>
                </button>
                <a href="{{ route('curriculum.index') }}" class="cf-btn-ghost" title="Retour (Échap)">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="cf-btn-label">Retour</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        /**
         * Normalise une liste (Collection de modèles OU tableau associatif)
         * → renvoie [ ['id' => ..., 'label' => ...], ... ]
         */
        $normalizeOptions = function ($items, $labelField = 'name') {
            $out = [];
            if (! $items) return $out;
            foreach ($items as $key => $item) {
                if (is_object($item)) {
                    $id = data_get($item, 'id', $key);
                    $label = data_get($item, $labelField)
                        ?? data_get($item, 'full_name')
                        ?? data_get($item, 'title')
                        ?? data_get($item, 'libelle')
                        ?? (string) $id;
                    $out[] = ['id' => $id, 'label' => $label];
                } else {
                    $out[] = ['id' => $key, 'label' => $item];
                }
            }
            return $out;
        };

        $classroomOptions  = $normalizeOptions($classrooms,  'name');
        $subjectOptions    = $normalizeOptions($subjects,    'name');
        $schoolYearOptions = $normalizeOptions($schoolYears, 'name');
    @endphp

    <style>
        @keyframes cfFadeUp  { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
        @keyframes cfShake   { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-5px)} 75%{transform:translateX(5px)} }
        @keyframes cfSpin    { to{transform:rotate(360deg)} }
        @keyframes cfPulse   { 0%,100%{opacity:1} 50%{opacity:0.5} }
        @keyframes cfSlideIn { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }

        .cf-header { display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap; }
        .cf-breadcrumb { display:flex; align-items:center; gap:0.4rem; font-size:0.78rem; color:#9ca3af; margin-bottom:0.4rem; }
        .cf-breadcrumb a { color:#6b7280; text-decoration:none; }
        .cf-breadcrumb a:hover { color:#4f46e5; text-decoration:underline; }
        .cf-breadcrumb .current { color:#111827; font-weight:600; }
        .cf-title  { font-size:1.6rem; font-weight:700; color:#111827; margin:0; }
        .cf-subtitle { font-size:0.875rem; color:#6b7280; margin:0.35rem 0 0; }
        .cf-header-actions { display:flex; gap:0.5rem; }
        .cf-btn-ghost {
            display:inline-flex; align-items:center; gap:0.5rem;
            padding:0.55rem 0.85rem; border-radius:0.5rem;
            font-size:0.85rem; font-weight:600;
            background:#fff; color:#374151; border:1px solid #e5e7eb;
            cursor:pointer; text-decoration:none; transition:all 0.2s ease;
        }
        .cf-btn-ghost:hover { background:#f9fafb; border-color:#d1d5db; transform:translateY(-1px); }
        @media (max-width:640px) { .cf-btn-label { display:none; } }

        .cf-layout { display:grid; grid-template-columns:1fr; gap:1.5rem; align-items:start; }
        @media (min-width:1100px) { .cf-layout { grid-template-columns: 1fr 340px; } }
        .cf-main { min-width:0; }
        .cf-side { position:sticky; top:1rem; }

        .cf-progress-wrap {
            position:sticky; top:0; z-index:20;
            background:rgba(255,255,255,0.95); backdrop-filter:blur(8px);
            padding:0.85rem 1.25rem; margin-bottom:1rem;
            border-radius:0.6rem; border:1px solid #f3f4f6;
            display:flex; align-items:center; gap:1rem;
            animation: cfFadeUp 0.5s ease both;
        }
        .cf-progress-label { font-size:0.75rem; font-weight:600; color:#6b7280; white-space:nowrap; text-transform:uppercase; letter-spacing:0.05em; }
        .cf-progress-track { flex:1; height:8px; background:#f3f4f6; border-radius:999px; overflow:hidden; }
        .cf-progress-bar {
            height:100%; background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius:999px; transition: width 0.5s cubic-bezier(0.16,1,0.3,1); width:0%;
        }
        .cf-progress-pct { font-size:0.85rem; font-weight:700; color:#4f46e5; min-width:3ch; text-align:right; }
        .cf-draft-badge {
            display:inline-flex; align-items:center; gap:0.35rem;
            padding:0.25rem 0.6rem; border-radius:999px;
            background:#fef3c7; color:#92400e;
            font-size:0.7rem; font-weight:600; white-space:nowrap;
        }
        .cf-draft-badge .dot { width:6px; height:6px; border-radius:50%; background:#f59e0b; animation: cfPulse 1.5s infinite; }

        .cf-card {
            background:#fff; border-radius:0.9rem; padding:1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 10px 40px -15px rgba(0,0,0,0.08);
            margin-bottom:1.25rem;
            animation: cfFadeUp 0.55s cubic-bezier(0.16,1,0.3,1) both;
        }
        .cf-card:nth-of-type(1) { animation-delay:0.02s; }
        .cf-card:nth-of-type(2) { animation-delay:0.08s; }
        .cf-card:nth-of-type(3) { animation-delay:0.14s; }
        .cf-card:nth-of-type(4) { animation-delay:0.20s; }

        .cf-section-header {
            display:flex; align-items:center; gap:0.75rem;
            padding-bottom:1rem; margin-bottom:1.25rem; border-bottom:1px solid #f3f4f6;
        }
        .cf-section-icon {
            width:42px; height:42px; border-radius:0.7rem;
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .cf-section-title { font-size:1rem; font-weight:700; color:#111827; margin:0; }
        .cf-section-desc  { font-size:0.78rem; color:#6b7280; margin:0.15rem 0 0; }

        .cf-grid { display:grid; grid-template-columns:1fr; gap:1.1rem; }
        @media (min-width:640px) { .cf-grid { grid-template-columns: 1fr 1fr; } }
        .cf-field { display:flex; flex-direction:column; gap:0.4rem; }
        .cf-field.full { grid-column: 1 / -1; }

        .cf-label {
            display:flex; align-items:center; gap:0.35rem;
            font-size:0.85rem; font-weight:600; color:#374151;
        }
        .cf-label .req { color:#ef4444; font-size:1rem; line-height:1; }
        .cf-label .opt { color:#9ca3af; font-weight:400; font-size:0.72rem; }
        .cf-tooltip {
            position:relative; display:inline-flex; align-items:center; justify-content:center;
            width:16px; height:16px; border-radius:50%;
            background:#e5e7eb; color:#6b7280; font-size:10px; font-weight:700;
            cursor:help;
        }
        .cf-tooltip:hover::after {
            content: attr(data-tip);
            position:absolute; bottom:130%; left:50%; transform:translateX(-50%);
            background:#111827; color:#fff; font-size:0.72rem; font-weight:400;
            padding:0.4rem 0.6rem; border-radius:0.35rem;
            z-index:10; animation: cfFadeUp 0.2s ease; width:max-content; max-width:240px;
            white-space:normal; line-height:1.3; text-align:center;
        }

        .cf-input, .cf-select, .cf-textarea {
            width:100%; padding:0.7rem 0.85rem;
            border:1.5px solid #e5e7eb; border-radius:0.6rem;
            font-size:0.9rem; color:#111827; background:#fff;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1);
            box-sizing:border-box; font-family:inherit;
        }
        .cf-input:focus, .cf-select:focus, .cf-textarea:focus {
            outline:none; border-color:#6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
            transform: translateY(-1px);
        }
        .cf-input:hover, .cf-select:hover { border-color:#d1d5db; }
        .cf-input.has-error, .cf-select.has-error, .cf-textarea.has-error { border-color:#ef4444; }
        .cf-input.has-error:focus, .cf-textarea.has-error:focus { box-shadow: 0 0 0 4px rgba(239,68,68,0.12); }
        .cf-textarea { resize:vertical; min-height:90px; }

        /* Select avec état "rempli" → bordure verte */
        .cf-select.filled { border-color:#10b981; background:#f0fdf4; }
        .cf-select.empty-warning { border-color:#f59e0b; background:#fffbeb; }

        .cf-select-wrap { position: relative; }
        .cf-select-loading {
            position:absolute; right:2.5rem; top:50%; transform:translateY(-50%);
            width:14px; height:14px; border:2px solid #e5e7eb; border-top-color:#6366f1;
            border-radius:50%; animation: cfSpin 0.6s linear infinite; display:none;
        }
        .cf-select-loading.visible { display: block; }

        /* Message "aucune option" */
        .cf-select-empty {
            display:flex; align-items:flex-start; gap:0.5rem;
            padding:0.6rem 0.85rem; margin-top:0.4rem;
            background:#fef2f2; color:#991b1b;
            border-radius:0.5rem; font-size:0.78rem;
            border-left:3px solid #ef4444;
        }
        .cf-select-empty a { color:#991b1b; font-weight:700; text-decoration:underline; }

        .cf-counter { font-size:0.72rem; color:#9ca3af; text-align:right; font-variant-numeric: tabular-nums; }
        .cf-counter.warning { color:#f59e0b; }
        .cf-counter.danger  { color:#ef4444; font-weight:600; }

        .cf-error { font-size:0.78rem; color:#dc2626; display:flex; align-items:center; gap:0.3rem; animation: cfShake 0.4s ease; }
        .cf-hint { font-size:0.72rem; color:#9ca3af; }
        .cf-hint-success { font-size:0.72rem; color:#10b981; display:flex; align-items:center; gap:0.3rem; }

        .cf-status-group { display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; grid-column:1/-1; }
        .cf-status-option {
            display:flex; align-items:center; gap:0.6rem;
            padding:0.85rem 1rem; border-radius:0.6rem;
            border:1.5px solid #e5e7eb; background:#fff;
            cursor:pointer; transition: all 0.2s ease; position:relative;
        }
        .cf-status-option:hover { border-color:#c7d2fe; background:#faf5ff; }
        .cf-status-option input[type=radio] { display:none; }
        .cf-status-option.draft.active { border-color:#f59e0b; background:#fef3c7; box-shadow: 0 0 0 3px rgba(245,158,11,0.15); }
        .cf-status-option.published.active { border-color:#10b981; background:#ecfdf5; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
        .cf-status-icon {
            width:36px; height:36px; border-radius:0.5rem;
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .cf-status-option.draft .cf-status-icon { background:#fef3c7; color:#f59e0b; }
        .cf-status-option.published .cf-status-icon { background:#d1fae5; color:#10b981; }
        .cf-status-title { font-weight:600; color:#111827; font-size:0.85rem; }
        .cf-status-desc  { font-size:0.72rem; color:#6b7280; margin-top:1px; }
        .cf-status-check {
            position:absolute; top:0.5rem; right:0.5rem;
            width:18px; height:18px; border-radius:50%;
            background:#4f46e5; color:#fff;
            display:none; align-items:center; justify-content:center;
            font-size:11px; font-weight:700;
        }
        .cf-status-option.active .cf-status-check { display: flex; }

        .cf-preview {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius:0.9rem; padding:1.5rem; color:#fff;
            box-shadow: 0 10px 30px -5px rgba(79,70,229,0.4);
            position:relative; overflow:hidden;
            animation: cfFadeUp 0.55s cubic-bezier(0.16,1,0.3,1) 0.3s both;
        }
        .cf-preview::before {
            content:''; position:absolute; top:-40px; right:-40px;
            width:120px; height:120px; border-radius:50%;
            background: rgba(255,255,255,0.1); filter:blur(20px);
        }
        .cf-preview-title { font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; opacity:0.85; margin:0 0 1rem; }
        .cf-preview-seq { display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem; }
        .cf-preview-num {
            width:48px; height:48px; border-radius:0.7rem;
            background: rgba(255,255,255,0.2); backdrop-filter: blur(8px);
            display:flex; align-items:center; justify-content:center;
            font-size:1.3rem; font-weight:800; flex-shrink:0;
        }
        .cf-preview-title-text {
            font-size:1rem; font-weight:700; line-height:1.3;
            overflow:hidden; text-overflow:ellipsis;
            display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical;
        }
        .cf-preview-meta {
            display:flex; flex-direction:column; gap:0.5rem;
            padding-top:1rem; border-top:1px solid rgba(255,255,255,0.2);
        }
        .cf-preview-meta-item { display:flex; align-items:center; gap:0.5rem; font-size:0.82rem; }
        .cf-preview-meta-item svg { opacity:0.8; flex-shrink:0; }
        .cf-preview-meta-item.empty { opacity:0.45; font-style:italic; }
        .cf-preview-badge {
            display:inline-flex; align-items:center; gap:0.35rem;
            margin-top:1rem; padding:0.35rem 0.75rem;
            background: rgba(255,255,255,0.2); backdrop-filter: blur(8px);
            border-radius:999px; font-size:0.72rem; font-weight:600;
        }

        .cf-actions {
            display:flex; justify-content:flex-end; gap:0.75rem;
            padding:1.25rem 1.5rem; margin-top:0.5rem;
            background:#f9fafb; border-radius:0.9rem;
            animation: cfFadeUp 0.55s ease 0.25s both;
            position: sticky; bottom: 1rem; z-index:15;
            box-shadow: 0 -4px 20px -8px rgba(0,0,0,0.06);
        }
        .cf-btn-cancel, .cf-btn-submit {
            display:inline-flex; align-items:center; gap:0.5rem;
            padding:0.7rem 1.35rem; border-radius:0.6rem;
            font-size:0.9rem; font-weight:600;
            cursor:pointer; border:none; transition:all 0.25s ease;
            text-decoration:none;
        }
        .cf-btn-cancel { background:#fff; color:#374151; border:1.5px solid #e5e7eb; }
        .cf-btn-cancel:hover { background:#f9fafb; border-color:#d1d5db; transform:translateY(-1px); }
        .cf-btn-submit {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color:#fff; box-shadow: 0 4px 14px rgba(79,70,229,0.35);
            min-width: 180px; justify-content: center;
        }
        .cf-btn-submit:hover:not(:disabled) { transform:translateY(-2px); box-shadow: 0 8px 22px rgba(79,70,229,0.45); }
        .cf-btn-submit:disabled { opacity:0.75; cursor:not-allowed; }
        .cf-btn-submit .spinner {
            display:none; width:16px; height:16px;
            border:2px solid rgba(255,255,255,0.4);
            border-top-color:#fff; border-radius:50%;
            animation: cfSpin 0.6s linear infinite;
        }
        .cf-btn-submit.loading .spinner { display:inline-block; }
        .cf-btn-submit.loading .icon-save,
        .cf-btn-submit.loading .btn-text { display:none; }
        .cf-btn-submit.loading::after { content: "Enregistrement…"; }

        .cf-alert { padding:0.9rem 1rem; border-radius:0.6rem; margin-bottom:1rem; font-size:0.875rem; display:flex; align-items:flex-start; gap:0.6rem; }
        .cf-alert-error { background:#fef2f2; color:#991b1b; border-left:4px solid #ef4444; animation: cfShake 0.5s ease; }

        .cf-toast-container { position:fixed; top:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:0.5rem; }
        .cf-toast {
            padding:0.85rem 1.1rem; border-radius:0.6rem;
            background:#111827; color:#fff; font-size:0.875rem; font-weight:500;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.3);
            animation: cfSlideIn 0.4s cubic-bezier(0.16,1,0.3,1);
            display:flex; align-items:center; gap:0.6rem;
        }
        .cf-toast.success { background:#059669; }
        .cf-toast.error   { background:#dc2626; }
        .cf-toast.info    { background:#2563eb; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="cf-alert cf-alert-error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span><strong>Erreur :</strong> {{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Barre progression --}}
            <div class="cf-progress-wrap">
                <span class="cf-progress-label">Progression</span>
                <div class="cf-progress-track">
                    <div class="cf-progress-bar" id="cf-progress"></div>
                </div>
                <span class="cf-progress-pct" id="cf-progress-pct">0%</span>
                <span class="cf-draft-badge" id="cf-draft-badge" style="display:none;">
                    <span class="dot"></span> Brouillon
                </span>
            </div>

            <div class="cf-layout">
                <div class="cf-main">
                    <form method="POST" action="{{ $action }}" id="cf-main" novalidate autocomplete="off">
                        @csrf
                        @if ($method !== 'POST') @method($method) @endif

                        {{-- ============ SECTION 1 : Identification ============ --}}
                        <div class="cf-card">
                            <div class="cf-section-header">
                                <div class="cf-section-icon" style="background:linear-gradient(135deg,#eef2ff,#fae8ff);color:#6366f1;">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="cf-section-title">Identification</h3>
                                    <p class="cf-section-desc">Classe, matière et année scolaire</p>
                                </div>
                            </div>

                            <div class="cf-grid">
                                {{-- Classe --}}
                                <div class="cf-field">
                                    <label for="classroom_id" class="cf-label">
                                        Classe <span class="req">*</span>
                                    </label>
                                    @if (count($classroomOptions) > 0)
                                        <select id="classroom_id" name="classroom_id"
                                                class="cf-select @error('classroom_id') has-error @enderror" required>
                                            <option value="">— Sélectionner une classe —</option>
                                            @foreach ($classroomOptions as $opt)
                                                <option value="{{ $opt['id'] }}"
                                                    @selected((string) old('classroom_id', $unit->classroom_id ?? '') === (string) $opt['id'])>
                                                    {{ $opt['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <select id="classroom_id" name="classroom_id" class="cf-select" disabled>
                                            <option>Aucune classe disponible</option>
                                        </select>
                                        <div class="cf-select-empty">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span>Aucune classe en base. <a href="{{ url('/classrooms/create') }}">Créer une classe</a></span>
                                        </div>
                                    @endif
                                    @error('classroom_id')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                {{-- Matière --}}
                                <div class="cf-field">
                                    <label for="subject_id" class="cf-label">
                                        Matière <span class="req">*</span>
                                    </label>
                                    @if (count($subjectOptions) > 0)
                                        <select id="subject_id" name="subject_id"
                                                class="cf-select @error('subject_id') has-error @enderror" required>
                                            <option value="">— Sélectionner une matière —</option>
                                            @foreach ($subjectOptions as $opt)
                                                <option value="{{ $opt['id'] }}"
                                                    @selected((string) old('subject_id', $unit->subject_id ?? '') === (string) $opt['id'])>
                                                    {{ $opt['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <select id="subject_id" name="subject_id" class="cf-select" disabled>
                                            <option>Aucune matière disponible</option>
                                        </select>
                                        <div class="cf-select-empty">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span>Aucune matière en base. <a href="{{ url('/subjects/create') }}">Créer une matière</a></span>
                                        </div>
                                    @endif
                                    @error('subject_id')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                {{-- Année scolaire --}}
                                <div class="cf-field">
                                    <label for="school_year_id" class="cf-label">
                                        Année scolaire <span class="req">*</span>
                                    </label>
                                    @if (count($schoolYearOptions) > 0)
                                        <select id="school_year_id" name="school_year_id"
                                                class="cf-select @error('school_year_id') has-error @enderror" required>
                                            <option value="">— Sélectionner une année —</option>
                                            @foreach ($schoolYearOptions as $opt)
                                                <option value="{{ $opt['id'] }}"
                                                    @selected((string) old('school_year_id', $unit->school_year_id ?? '') === (string) $opt['id'])>
                                                    {{ $opt['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <select id="school_year_id" name="school_year_id" class="cf-select" disabled>
                                            <option>Aucune année disponible</option>
                                        </select>
                                        <div class="cf-select-empty">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span>Aucune année scolaire. <a href="{{ url('/school-years/create') }}">Créer une année</a></span>
                                        </div>
                                    @endif
                                    @error('school_year_id')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                {{-- Période --}}
                                <div class="cf-field">
                                    <label for="period" class="cf-label">
                                        Période <span class="req">*</span>
                                        <span class="cf-tooltip" data-tip="Ex : Trimestre 1, Semestre 2…">?</span>
                                    </label>
                                    <input id="period" name="period" type="text"
                                           value="{{ old('period', $unit->period ?? '') }}"
                                           placeholder="Ex : Trimestre 1"
                                           class="cf-input @error('period') has-error @enderror" required>
                                    @error('period')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- ============ SECTION 2 : Contenu pédagogique ============ --}}
                        <div class="cf-card">
                            <div class="cf-section-header">
                                <div class="cf-section-icon" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);color:#10b981;">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="cf-section-title">Contenu pédagogique</h3>
                                    <p class="cf-section-desc">Séquence, titre, objectifs et déroulement</p>
                                </div>
                            </div>

                            <div class="cf-grid">
                                <div class="cf-field">
                                    <label for="sequence" class="cf-label">
                                        N° de séquence <span class="req">*</span>
                                        <span class="cf-tooltip" data-tip="Ordre de la séquence dans la période (1-1000)">?</span>
                                    </label>
                                    <input id="sequence" name="sequence" type="number" min="1" max="1000"
                                           value="{{ old('sequence', $unit->sequence ?? 1) }}"
                                           class="cf-input @error('sequence') has-error @enderror" required>
                                    @error('sequence')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="cf-field">
                                    <label for="hours" class="cf-label">
                                        Durée prévue <span class="opt">(heures, facultatif)</span>
                                    </label>
                                    <input id="hours" name="hours" type="number" min="0.01" step="0.25"
                                           value="{{ old('hours', $unit->hours ?? '') }}"
                                           placeholder="Ex : 2.5"
                                           class="cf-input @error('hours') has-error @enderror">
                                    @error('hours')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="cf-field full">
                                    <label for="title" class="cf-label">
                                        Titre de la leçon / séquence <span class="req">*</span>
                                    </label>
                                    <input id="title" name="title" type="text"
                                           value="{{ old('title', $unit->title ?? '') }}"
                                           placeholder="Ex : Les fractions équivalentes"
                                           class="cf-input @error('title') has-error @enderror"
                                           maxlength="255" required>
                                    <span class="cf-counter" data-counter-for="title" data-max="255">0 / 255</span>
                                    @error('title')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="cf-field full">
                                    <label for="learning_objectives" class="cf-label">
                                        Objectifs pédagogiques <span class="req">*</span>
                                        <span class="cf-tooltip" data-tip="Ce que l'élève doit savoir faire à la fin de la séquence">?</span>
                                    </label>
                                    <textarea id="learning_objectives" name="learning_objectives" rows="3"
                                              placeholder="À la fin de cette séquence, l'élève sera capable de…"
                                              class="cf-textarea @error('learning_objectives') has-error @enderror"
                                              maxlength="2000" required>{{ old('learning_objectives', $unit->learning_objectives ?? '') }}</textarea>
                                    <span class="cf-counter" data-counter-for="learning_objectives" data-max="2000">0 / 2000</span>
                                    @error('learning_objectives')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="cf-field full">
                                    <label for="content" class="cf-label">
                                        Contenu et déroulement <span class="req">*</span>
                                    </label>
                                    <textarea id="content" name="content" rows="6"
                                              placeholder="Détaillez les étapes, activités et ressources…"
                                              class="cf-textarea @error('content') has-error @enderror"
                                              maxlength="5000" required>{{ old('content', $unit->content ?? '') }}</textarea>
                                    <span class="cf-counter" data-counter-for="content" data-max="5000">0 / 5000</span>
                                    @error('content')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- ============ SECTION 3 : Évaluation ============ --}}
                        <div class="cf-card">
                            <div class="cf-section-header">
                                <div class="cf-section-icon" style="background:linear-gradient(135deg,#dbeafe,#e0e7ff);color:#2563eb;">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="cf-section-title">Évaluation</h3>
                                    <p class="cf-section-desc">Méthodes d'évaluation <span class="opt">(facultatif)</span></p>
                                </div>
                            </div>

                            <div class="cf-grid">
                                <div class="cf-field full">
                                    <label for="assessment_methods" class="cf-label">
                                        Méthodes d'évaluation
                                        <span class="cf-tooltip" data-tip="Contrôles, devoirs, observations, projets…">?</span>
                                    </label>
                                    <textarea id="assessment_methods" name="assessment_methods" rows="3"
                                              placeholder="Ex : contrôle écrit, exercices d'application, participation orale…"
                                              class="cf-textarea @error('assessment_methods') has-error @enderror"
                                              maxlength="1500">{{ old('assessment_methods', $unit->assessment_methods ?? '') }}</textarea>
                                    <span class="cf-counter" data-counter-for="assessment_methods" data-max="1500">0 / 1500</span>
                                    @error('assessment_methods')<span class="cf-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- ============ SECTION 4 : Publication ============ --}}
                        <div class="cf-card">
                            <div class="cf-section-header">
                                <div class="cf-section-icon" style="background:linear-gradient(135deg,#fef3c7,#fde68a);color:#f59e0b;">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="cf-section-title">Publication</h3>
                                    <p class="cf-section-desc">Choisissez le statut de la séquence</p>
                                </div>
                            </div>

                            <div class="cf-grid">
                                <div class="cf-status-group">
                                    <label class="cf-status-option draft {{ old('status', $unit->status ?? 'draft') === 'draft' ? 'active' : '' }}">
                                        <input type="radio" name="status" value="draft"
                                               @checked(old('status', $unit->status ?? 'draft') === 'draft')>
                                        <div class="cf-status-icon">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="cf-status-title">Brouillon</div>
                                            <div class="cf-status-desc">Visible uniquement par vous</div>
                                        </div>
                                        <span class="cf-status-check">✓</span>
                                    </label>

                                    <label class="cf-status-option published {{ old('status', $unit->status ?? 'draft') === 'published' ? 'active' : '' }}">
                                        <input type="radio" name="status" value="published"
                                               @checked(old('status', $unit->status ?? 'draft') === 'published')>
                                        <div class="cf-status-icon">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="cf-status-title">Publié</div>
                                            <div class="cf-status-desc">Visible par les enseignants</div>
                                        </div>
                                        <span class="cf-status-check">✓</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- ============ Actions ============ --}}
                        <div class="cf-actions">
                            <a href="{{ route('curriculum.index') }}" class="cf-btn-cancel">Annuler</a>
                            <button type="submit" class="cf-btn-submit" id="cf-submit">
                                <svg class="icon-save" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="spinner"></span>
                                <span class="btn-text">{{ $method === 'POST' ? 'Créer la séquence' : 'Enregistrer les modifications' }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Sidebar aperçu --}}
                <aside class="cf-side">
                    <div class="cf-preview">
                        <p class="cf-preview-title">Aperçu en direct</p>
                        <div class="cf-preview-seq">
                            <div class="cf-preview-num" id="preview-seq">1</div>
                            <div class="cf-preview-title-text" id="preview-title">Titre de la séquence…</div>
                        </div>
                        <div class="cf-preview-meta">
                            <div class="cf-preview-meta-item empty" id="preview-class">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                </svg>
                                <span>Classe non sélectionnée</span>
                            </div>
                            <div class="cf-preview-meta-item empty" id="preview-subject">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/>
                                </svg>
                                <span>Matière non sélectionnée</span>
                            </div>
                            <div class="cf-preview-meta-item empty" id="preview-period">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Période non renseignée</span>
                            </div>
                            <div class="cf-preview-meta-item empty" id="preview-hours">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Durée non spécifiée</span>
                            </div>
                        </div>
                        <div class="cf-preview-badge" id="preview-status">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                            </svg>
                            <span>Brouillon</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <div class="cf-toast-container" id="cf-toast-container"></div>

    <script>
        (function () {
            'use strict';
            function ready(fn) { document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn); }

            ready(function () {
                var form = document.getElementById('cf-main');
                if (!form) return;

                var storageKey = 'draft_curriculum_' + (window.location.pathname.indexOf('edit') !== -1
                    ? 'edit_' + window.location.pathname.split('/').pop()
                    : 'create');
                var submitBtn = document.getElementById('cf-submit');
                var resetBtn  = document.getElementById('cf-reset');
                var dirty = false;

                // ============ Toast ============
                function toast(msg, type) {
                    type = type || 'info';
                    var c = document.getElementById('cf-toast-container');
                    if (!c) return;
                    var t = document.createElement('div');
                    t.className = 'cf-toast ' + type;
                    t.textContent = msg;
                    c.appendChild(t);
                    setTimeout(function () {
                        t.style.opacity = '0'; t.style.transition = 'opacity 0.3s';
                        setTimeout(function () { t.remove(); }, 300);
                    }, 2500);
                }

                // ============ Feedback visuel sur les selects ============
                function refreshSelectStates() {
                    ['classroom_id', 'subject_id', 'school_year_id'].forEach(function (id) {
                        var el = document.getElementById(id);
                        if (!el || el.disabled) return;
                        el.classList.toggle('filled', el.value !== '');
                        el.classList.toggle('empty-warning', el.value === '' && dirty);
                    });
                }

                // ============ Progress ============
                var progressBar = document.getElementById('cf-progress');
                var progressPct = document.getElementById('cf-progress-pct');

                function updateProgress() {
                    var names = {};
                    form.querySelectorAll('[required]').forEach(function (el) {
                        names[el.name] = true;
                    });
                    var total = Object.keys(names).length;
                    var filled = 0;
                    Object.keys(names).forEach(function (name) {
                        var els = form.querySelectorAll('[name="' + name + '"]');
                        var ok = false;
                        els.forEach(function (el) {
                            if (el.type === 'radio') {
                                if (el.checked) ok = true;
                            } else if (el.value && el.value.trim() !== '') {
                                ok = true;
                            }
                        });
                        if (ok) filled++;
                    });
                    var pct = total ? Math.round((filled / total) * 100) : 0;
                    if (progressBar) progressBar.style.width = pct + '%';
                    if (progressPct) progressPct.textContent = pct + '%';
                }

                // ============ Compteurs ============
                form.querySelectorAll('[data-counter-for]').forEach(function (counter) {
                    var name = counter.dataset.counterFor;
                    var max = parseInt(counter.dataset.max, 10);
                    var el = form.querySelector('[name="' + name + '"]');
                    if (!el) return;
                    function refresh() {
                        var len = el.value.length;
                        counter.textContent = len + ' / ' + max;
                        counter.classList.toggle('warning', len > max * 0.8 && len <= max * 0.95);
                        counter.classList.toggle('danger', len > max * 0.95);
                    }
                    el.addEventListener('input', refresh);
                    refresh();
                });

                // ============ Statut ============
                form.querySelectorAll('.cf-status-option').forEach(function (label) {
                    label.addEventListener('click', function () {
                        form.querySelectorAll('.cf-status-option').forEach(function (l) {
                            l.classList.remove('active');
                        });
                        label.classList.add('active');
                        label.querySelector('input').checked = true;
                        updatePreview();
                    });
                });

                // ============ Aperçu ============
                var titleInput    = form.querySelector('[name="title"]');
                var sequenceInput = form.querySelector('[name="sequence"]');
                var classSelect   = form.querySelector('[name="classroom_id"]');
                var subjectSelect = form.querySelector('[name="subject_id"]');
                var periodInput   = form.querySelector('[name="period"]');
                var hoursInput    = form.querySelector('[name="hours"]');

                function updatePreview() {
                    var title = titleInput ? titleInput.value.trim() : '';
                    document.getElementById('preview-title').textContent = title || 'Titre de la séquence…';
                    document.getElementById('preview-seq').textContent = (sequenceInput && sequenceInput.value) || '1';

                    var classEl = document.getElementById('preview-class');
                    if (classSelect && classSelect.value && classSelect.selectedIndex >= 0) {
                        classEl.classList.remove('empty');
                        classEl.querySelector('span').textContent = classSelect.options[classSelect.selectedIndex].text;
                    } else {
                        classEl.classList.add('empty');
                        classEl.querySelector('span').textContent = 'Classe non sélectionnée';
                    }

                    var subjectEl = document.getElementById('preview-subject');
                    if (subjectSelect && subjectSelect.value && subjectSelect.selectedIndex >= 0) {
                        subjectEl.classList.remove('empty');
                        subjectEl.querySelector('span').textContent = subjectSelect.options[subjectSelect.selectedIndex].text;
                    } else {
                        subjectEl.classList.add('empty');
                        subjectEl.querySelector('span').textContent = 'Matière non sélectionnée';
                    }

                    var periodEl = document.getElementById('preview-period');
                    var period = periodInput ? periodInput.value.trim() : '';
                    if (period) {
                        periodEl.classList.remove('empty');
                        periodEl.querySelector('span').textContent = period;
                    } else {
                        periodEl.classList.add('empty');
                        periodEl.querySelector('span').textContent = 'Période non renseignée';
                    }

                    var hoursEl = document.getElementById('preview-hours');
                    var hours = hoursInput ? hoursInput.value.trim() : '';
                    if (hours) {
                        hoursEl.classList.remove('empty');
                        hoursEl.querySelector('span').textContent = hours + ' heure' + (parseFloat(hours) > 1 ? 's' : '');
                    } else {
                        hoursEl.classList.add('empty');
                        hoursEl.querySelector('span').textContent = 'Durée non spécifiée';
                    }

                    var statusVal = (form.querySelector('[name="status"]:checked') || {}).value || 'draft';
                    var statusBadge = document.getElementById('preview-status');
                    statusBadge.querySelector('span').textContent = statusVal === 'published' ? 'Publié' : 'Brouillon';
                    statusBadge.style.background = statusVal === 'published'
                        ? 'rgba(16,185,129,0.3)' : 'rgba(245,158,11,0.3)';
                }

                // ============ Draft ============
                function saveDraft() {
                    if (!dirty) return;
                    try {
                        var data = {};
                        form.querySelectorAll('input, select, textarea').forEach(function (el) {
                            if (!el.name || el.type === 'password' || el.type === 'file') return;
                            if (el.type === 'radio') {
                                if (el.checked) data[el.name] = el.value;
                            } else {
                                data[el.name] = el.value;
                            }
                        });
                        localStorage.setItem(storageKey, JSON.stringify(data));
                        var badge = document.getElementById('cf-draft-badge');
                        if (badge) badge.style.display = 'inline-flex';
                    } catch (e) {}
                }

                function restoreDraft() {
                    try {
                        var raw = localStorage.getItem(storageKey);
                        if (!raw) return;
                        var data = JSON.parse(raw);
                        var any = false;
                        Object.keys(data).forEach(function (name) {
                            if (name === 'status') {
                                var radio = form.querySelector('[name="status"][value="' + data[name] + '"]');
                                if (radio && !radio.checked) {
                                    radio.checked = true;
                                    form.querySelectorAll('.cf-status-option').forEach(function (l) {
                                        l.classList.toggle('active', l.querySelector('input').checked);
                                    });
                                    any = true;
                                }
                                return;
                            }
                            var el = form.querySelector('[name="' + name + '"]');
                            if (el && data[name] && !el.value) {
                                el.value = data[name];
                                any = true;
                            }
                        });
                        if (any) {
                            toast('Brouillon restauré', 'info');
                        }
                    } catch (e) {}
                }

                function clearDraft() {
                    try { localStorage.removeItem(storageKey); } catch (e) {}
                    var badge = document.getElementById('cf-draft-badge');
                    if (badge) badge.style.display = 'none';
                }

                // ============ Events ============
                function onFormChange() {
                    dirty = true;
                    updateProgress();
                    updatePreview();
                    refreshSelectStates();
                    saveDraft();
                }
                form.addEventListener('input', onFormChange);
                form.addEventListener('change', onFormChange);

                form.addEventListener('submit', function (e) {
                    // Vérification client-side : les 3 selects doivent être remplis
                    var missing = [];
                    ['classroom_id', 'subject_id', 'school_year_id'].forEach(function (id) {
                        var el = document.getElementById(id);
                        if (el && !el.disabled && !el.value) {
                            var label = form.querySelector('label[for="' + id + '"]');
                            missing.push(label ? label.textContent.replace('*', '').trim() : id);
                        }
                    });
                    if (missing.length > 0) {
                        e.preventDefault();
                        toast('Veuillez sélectionner : ' + missing.join(', '), 'error');
                        var first = document.getElementById(
                            missing[0] === 'Classe' ? 'classroom_id' :
                            missing[0] === 'Matière' ? 'subject_id' : 'school_year_id'
                        );
                        if (first) first.focus();
                        return;
                    }
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                    clearDraft();
                });

                if (resetBtn) resetBtn.addEventListener('click', function () {
                    if (!confirm('Réinitialiser tous les champs ? Le brouillon sera effacé.')) return;
                    form.reset();
                    clearDraft();
                    dirty = false;
                    form.querySelectorAll('.cf-status-option').forEach(function (l) {
                        l.classList.toggle('active', l.querySelector('input').checked);
                    });
                    updateProgress();
                    updatePreview();
                    refreshSelectStates();
                    toast('Formulaire réinitialisé', 'info');
                });

                window.addEventListener('beforeunload', function (e) {
                    if (dirty) {
                        e.preventDefault();
                        e.returnValue = '';
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                        e.preventDefault();
                        if (!submitBtn.disabled) form.requestSubmit();
                    }
                    if (e.key === 'Escape' && !e.target.matches('input, textarea, select')) {
                        window.location.href = '{{ route("curriculum.index") }}';
                    }
                });

                var firstError = form.querySelector('.has-error');
                if (firstError) {
                    firstError.focus({ preventScroll: true });
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                // ============ Init ============
                restoreDraft();
                updateProgress();
                updatePreview();
                refreshSelectStates();
            });
        })();
    </script>
</x-app-layout>