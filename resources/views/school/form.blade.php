<x-app-layout>
    <x-slot name="header">
        <div class="frm-header">
            <div>
                <nav class="frm-breadcrumb" aria-label="Fil d'Ariane">
                    <a href="{{ route('dashboard') ?? '/' }}">Accueil</a>
                    <span>›</span>
                    <a href="{{ url()->previous() }}">Retour</a>
                    <span>›</span>
                    <span class="current">{{ $title }}</span>
                </nav>
                <h2 class="frm-title">{{ $title }}</h2>
                <p class="frm-subtitle">
                    Remplissez les informations ci-dessous — les champs marqués <span style="color:#ef4444;font-weight:700;">*</span> sont obligatoires
                </p>
            </div>
            <div class="frm-header-actions">
                <button type="button" class="frm-btn-ghost" id="frm-reset" title="Réinitialiser">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="frm-btn-label">Réinitialiser</span>
                </button>
                <a href="{{ url()->previous() }}" class="frm-btn-ghost" title="Annuler (Échap)">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span class="frm-btn-label">Annuler</span>
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        @keyframes frmFadeUp  { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
        @keyframes frmShake   { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-5px)} 75%{transform:translateX(5px)} }
        @keyframes frmSpin    { to{transform:rotate(360deg)} }
        @keyframes frmPulse   { 0%,100%{opacity:1} 50%{opacity:0.5} }
        @keyframes frmSlideIn { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }

        /* Header */
        .frm-header { display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap; }
        .frm-breadcrumb {
            display: flex; align-items: center; gap: 0.4rem;
            font-size: 0.78rem; color: #9ca3af; margin-bottom: 0.4rem;
        }
        .frm-breadcrumb a { color: #6b7280; text-decoration: none; }
        .frm-breadcrumb a:hover { color: #4f46e5; text-decoration: underline; }
        .frm-breadcrumb .current { color: #111827; font-weight: 600; }
        .frm-title  { font-size:1.6rem; font-weight:700; color:#111827; margin:0; }
        .frm-subtitle { font-size:0.875rem; color:#6b7280; margin:0.35rem 0 0; }
        .frm-header-actions { display: flex; gap: 0.5rem; }
        .frm-btn-ghost {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.55rem 0.85rem; border-radius: 0.5rem;
            font-size: 0.85rem; font-weight: 600;
            background: #fff; color: #374151; border: 1px solid #e5e7eb;
            cursor: pointer; text-decoration: none; transition: all 0.2s ease;
        }
        .frm-btn-ghost:hover { background: #f9fafb; border-color: #d1d5db; transform: translateY(-1px); }
        @media (max-width: 640px) { .frm-btn-label { display: none; } }

        /* Barre de progression */
        .frm-progress-wrap {
            position: sticky; top: 0; z-index: 20;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
            padding: 0.75rem 1.5rem; margin-bottom: 1rem;
            border-radius: 0.6rem; border: 1px solid #f3f4f6;
            display: flex; align-items: center; gap: 1rem;
            animation: frmFadeUp 0.5s ease both;
        }
        .frm-progress-label { font-size: 0.78rem; font-weight: 600; color: #6b7280; white-space: nowrap; }
        .frm-progress-track {
            flex: 1; height: 8px; background: #f3f4f6; border-radius: 999px; overflow: hidden;
        }
        .frm-progress-bar {
            height: 100%; background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 999px; transition: width 0.5s cubic-bezier(0.16,1,0.3,1);
            width: 0%;
        }
        .frm-progress-pct { font-size: 0.85rem; font-weight: 700; color: #4f46e5; min-width: 3ch; text-align: right; }

        /* Cards */
        .frm-card {
            background:#fff; border-radius:0.9rem; padding:1.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 10px 40px -15px rgba(0,0,0,0.08);
            margin-bottom:1.25rem;
            animation: frmFadeUp 0.55s cubic-bezier(0.16,1,0.3,1) both;
        }
        .frm-card:nth-of-type(2) { animation-delay: 0.06s; }
        .frm-card:nth-of-type(3) { animation-delay: 0.12s; }
        .frm-section-header {
            display:flex; align-items:center; gap:0.75rem;
            padding-bottom:1rem; margin-bottom:1.5rem; border-bottom:1px solid #f3f4f6;
        }
        .frm-section-icon {
            width:40px; height:40px; border-radius:0.65rem;
            display:flex; align-items:center; justify-content:center;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color:#6366f1;
            flex-shrink: 0;
        }
        .frm-section-title { font-size:1.05rem; font-weight:700; color:#111827; margin:0; }
        .frm-section-desc  { font-size:0.8rem; color:#6b7280; margin:0.15rem 0 0; }

        /* Grille */
        .frm-grid { display:grid; grid-template-columns:1fr; gap:1.25rem; }
        @media (min-width:640px) { .frm-grid { grid-template-columns: 1fr 1fr; } }
        .frm-field { display:flex; flex-direction:column; gap:0.4rem; }
        .frm-field.full { grid-column: 1 / -1; }

        /* Label + tooltip */
        .frm-label { display:flex; align-items:center; gap:0.4rem; font-size:0.85rem; font-weight:600; color:#374151; }
        .frm-label .req { color:#ef4444; font-size:1rem; line-height:1; }
        .frm-label .opt { color:#9ca3af; font-weight:400; font-size:0.75rem; }
        .frm-tooltip {
            position: relative; display: inline-flex; align-items: center; justify-content: center;
            width: 16px; height: 16px; border-radius: 50%;
            background: #e5e7eb; color: #6b7280; font-size: 10px; font-weight: 700;
            cursor: help;
        }
        .frm-tooltip:hover::after {
            content: attr(data-tip);
            position: absolute; bottom: 130%; left: 50%; transform: translateX(-50%);
            background: #111827; color: #fff; font-size: 0.75rem; font-weight: 400;
            padding: 0.4rem 0.6rem; border-radius: 0.35rem; white-space: nowrap;
            z-index: 10; animation: frmFadeUp 0.2s ease;
        }

        /* Inputs */
        .frm-input, .frm-select, .frm-textarea {
            width:100%; padding:0.7rem 0.85rem;
            border:1.5px solid #e5e7eb; border-radius:0.6rem;
            font-size:0.9rem; color:#111827; background:#fff;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1);
            box-sizing:border-box; font-family:inherit;
        }
        .frm-input:focus, .frm-select:focus, .frm-textarea:focus {
            outline:none; border-color:#6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
            transform: translateY(-1px);
        }
        .frm-input:hover, .frm-select:hover { border-color:#d1d5db; }
        .frm-input.has-error, .frm-select.has-error { border-color:#ef4444; }
        .frm-input.has-error:focus { box-shadow: 0 0 0 4px rgba(239,68,68,0.12); }
        .frm-input.valid { border-color: #10b981; }
        .frm-input.valid:focus { box-shadow: 0 0 0 4px rgba(16,185,129,0.12); }
        .frm-input.has-icon { padding-right: 2.6rem; }

        /* Password toggle */
        .frm-input-wrap { position: relative; }
        .frm-pwd-toggle {
            position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%);
            background: transparent; border: none; cursor: pointer;
            color: #6b7280; padding: 0.25rem;
            display: flex; align-items: center;
        }
        .frm-pwd-toggle:hover { color: #4f46e5; }

        /* Compteur */
        .frm-counter {
            font-size: 0.72rem; color: #9ca3af; text-align: right;
            font-variant-numeric: tabular-nums;
        }
        .frm-counter.warning { color: #f59e0b; }
        .frm-counter.danger  { color: #ef4444; font-weight: 600; }

        /* Messages */
        .frm-error {
            font-size:0.78rem; color:#dc2626; display:flex; align-items:center; gap:0.3rem;
            animation: frmShake 0.4s ease;
        }
        .frm-hint { font-size:0.75rem; color:#9ca3af; }
        .frm-success {
            font-size:0.78rem; color:#10b981; display:flex; align-items:center; gap:0.3rem;
        }

        /* Barre d'actions */
        .frm-actions {
            display:flex; justify-content:flex-end; gap:0.75rem;
            padding:1.25rem 1.75rem; margin-top:0.5rem;
            background:#f9fafb; border-radius:0.9rem;
            animation: frmFadeUp 0.55s ease 0.15s both;
            position: sticky; bottom: 1rem;
            box-shadow: 0 -4px 20px -8px rgba(0,0,0,0.06);
            z-index: 15;
        }
        .frm-btn-cancel, .frm-btn-submit {
            display:inline-flex; align-items:center; gap:0.5rem;
            padding:0.7rem 1.35rem; border-radius:0.6rem;
            font-size:0.9rem; font-weight:600;
            cursor:pointer; border:none; transition:all 0.25s ease;
            text-decoration:none;
        }
        .frm-btn-cancel { background:#fff; color:#374151; border:1.5px solid #e5e7eb; }
        .frm-btn-cancel:hover { background:#f9fafb; border-color:#d1d5db; transform: translateY(-1px); }

        .frm-btn-submit {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color:#fff; box-shadow: 0 4px 14px rgba(79,70,229,0.35);
            min-width: 160px; justify-content: center;
        }
        .frm-btn-submit:hover:not(:disabled) { transform:translateY(-2px); box-shadow: 0 8px 22px rgba(79,70,229,0.45); }
        .frm-btn-submit:disabled { opacity: 0.75; cursor: not-allowed; }
        .frm-btn-submit .spinner {
            display:none; width:16px; height:16px;
            border:2px solid rgba(255,255,255,0.4);
            border-top-color:#fff; border-radius:50%;
            animation: frmSpin 0.6s linear infinite;
        }
        .frm-btn-submit.loading .spinner { display: inline-block; }
        .frm-btn-submit.loading .icon-save { display: none; }
        .frm-btn-submit.loading .btn-text { display: none; }
        .frm-btn-submit.loading::after { content: "Enregistrement…"; }

        /* Alertes */
        .frm-alert { padding:0.9rem 1rem; border-radius:0.6rem; margin-bottom:1rem; font-size:0.875rem; }
        .frm-alert-error { background:#fef2f2; color:#991b1b; border-left:4px solid #ef4444; animation: frmShake 0.5s ease; }
        .frm-alert-info  { background:#eff6ff; color:#1e40af; border-left:4px solid #3b82f6; }

        /* Draft indicator */
        .frm-draft-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.3rem 0.65rem; border-radius: 999px;
            background: #fef3c7; color: #92400e;
            font-size: 0.72rem; font-weight: 600;
        }
        .frm-draft-badge .dot {
            width: 6px; height: 6px; border-radius: 50%; background: #f59e0b;
            animation: frmPulse 1.5s infinite;
        }

        /* Toast */
        .frm-toast-container {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .frm-toast {
            padding: 0.85rem 1.1rem; border-radius: 0.6rem;
            background: #111827; color: #fff;
            font-size: 0.875rem; font-weight: 500;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.3);
            animation: frmSlideIn 0.4s cubic-bezier(0.16,1,0.3,1);
        }
        .frm-toast.success { background: #059669; }
        .frm-toast.error   { background: #dc2626; }
        .frm-toast.info    { background: #2563eb; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Barre de progression --}}
            <div class="frm-progress-wrap">
                <span class="frm-progress-label">Progression</span>
                <div class="frm-progress-track">
                    <div class="frm-progress-bar" id="frm-progress"></div>
                </div>
                <span class="frm-progress-pct" id="frm-progress-pct">0%</span>
                <span class="frm-draft-badge" id="frm-draft-badge" style="display:none;">
                    <span class="dot"></span> Brouillon
                </span>
            </div>

            @if ($errors->any())
                <div class="frm-alert frm-alert-error">
                    <strong>Erreur :</strong> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ $action }}" id="frm-main" novalidate autocomplete="off">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                @php
                    $sections = [];
                    foreach ($fields as $name => $field) {
                        $key = $field['section'] ?? 'Informations';
                        $sections[$key][$name] = $field;
                    }
                @endphp

                @foreach ($sections as $sectionTitle => $sectionFields)
                    <div class="frm-card">
                        <div class="frm-section-header">
                            <div class="frm-section-icon">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="frm-section-title">{{ $sectionTitle }}</h3>
                                <p class="frm-section-desc">Renseignez les champs ci-dessous</p>
                            </div>
                        </div>

                        <div class="frm-grid">
                            @foreach ($sectionFields as $name => $field)
                                @php
                                    $value = old($name, ($field['type'] ?? null) === 'password' ? '' : data_get($record, $name));
                                    if ($value instanceof \DateTimeInterface) $value = $value->format('Y-m-d');
                                    if (is_bool($value)) $value = $value ? '1' : '0';
                                    if (($field['type'] ?? null) === 'time' && is_string($value)) $value = substr($value, 0, 5);
                                    $hasError = $errors->has($name);
                                    $isFull = ($field['full'] ?? false) || in_array($field['type'] ?? 'text', ['textarea']);
                                    $maxLen = $field['attributes']['maxlength'] ?? null;
                                @endphp

                                <div class="frm-field {{ $isFull ? 'full' : '' }}">
                                    <label for="{{ $name }}" class="frm-label">
                                        {{ $field['label'] }}
                                        @if ($field['required'] ?? false)
                                            <span class="req">*</span>
                                        @else
                                            <span class="opt">(facultatif)</span>
                                        @endif
                                        @if (!empty($field['hint']))
                                            <span class="frm-tooltip" data-tip="{{ $field['hint'] }}">?</span>
                                        @endif
                                    </label>

                                    @if ($field['type'] === 'select')
                                        <select id="{{ $name }}" name="{{ $name }}"
                                                class="frm-select {{ $hasError ? 'has-error' : '' }}"
                                                @required($field['required'] ?? false)>
                                            <option value="">— Sélectionner —</option>
                                            @foreach ($field['options'] as $optionValue => $optionLabel)
                                                <option value="{{ $optionValue }}" @selected((string)$value === (string)$optionValue)>
                                                    {{ $optionLabel }}
                                                </option>
                                            @endforeach
                                        </select>

                                    @elseif ($field['type'] === 'textarea')
                                        <textarea id="{{ $name }}" name="{{ $name }}" rows="4"
                                                  class="frm-textarea {{ $hasError ? 'has-error' : '' }}"
                                                  @required($field['required'] ?? false)
                                                  @if($maxLen) maxlength="{{ $maxLen }}" @endif
                                                  @foreach (($field['attributes'] ?? []) as $attr => $attrValue)
                                                      {{ $attr }}="{{ $attrValue }}"
                                                  @endforeach>{{ $value }}</textarea>
                                        @if ($maxLen)
                                            <span class="frm-counter" data-counter-for="{{ $name }}" data-max="{{ $maxLen }}">
                                                {{ strlen($value) }} / {{ $maxLen }}
                                            </span>
                                        @endif

                                    @elseif ($field['type'] === 'password')
                                        <div class="frm-input-wrap">
                                            <input id="{{ $name }}" name="{{ $name }}" type="password"
                                                   class="frm-input has-icon {{ $hasError ? 'has-error' : '' }}"
                                                   @required($field['required'] ?? false)>
                                            <button type="button" class="frm-pwd-toggle"
                                                    data-target="{{ $name }}" title="Afficher / masquer">
                                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </button>
                                        </div>

                                    @else
                                        <input id="{{ $name }}" name="{{ $name }}"
                                               type="{{ $field['type'] }}" value="{{ $value }}"
                                               class="frm-input {{ $hasError ? 'has-error' : '' }}"
                                               @required($field['required'] ?? false)
                                               @foreach (($field['attributes'] ?? []) as $attr => $attrValue)
                                                   {{ $attr }}="{{ $attrValue }}"
                                               @endforeach>
                                    @endif

                                    @error($name)
                                        <span class="frm-error">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="frm-actions">
                    <button type="button" class="frm-btn-cancel" id="frm-cancel">Annuler</button>
                    <button type="submit" class="frm-btn-submit" id="frm-submit">
                        <svg class="icon-save" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="spinner"></span>
                        <span class="btn-text">Enregistrer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Toast --}}
    <div class="frm-toast-container" id="frm-toast-container"></div>

    <script>
        (function () {
            'use strict';
            function ready(fn) { document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn); }

            ready(function () {
                var form = document.getElementById('frm-main');
                if (!form) return;

                var storageKey = 'draft_' + window.location.pathname;
                var submitBtn = document.getElementById('frm-submit');
                var cancelBtn = document.getElementById('frm-cancel');
                var resetBtn  = document.getElementById('frm-reset');
                var dirty = false;

                // ============ Toast ============
                function toast(msg, type) {
                    type = type || 'info';
                    var c = document.getElementById('frm-toast-container');
                    if (!c) return;
                    var t = document.createElement('div');
                    t.className = 'frm-toast ' + type;
                    t.textContent = msg;
                    c.appendChild(t);
                    setTimeout(function () {
                        t.style.opacity = '0'; t.style.transition = 'opacity 0.3s';
                        setTimeout(function () { t.remove(); }, 300);
                    }, 2500);
                }

                // ============ Progression ============
                var progressBar = document.getElementById('frm-progress');
                var progressPct = document.getElementById('frm-progress-pct');
                var requiredInputs = form.querySelectorAll('[required]');

                function updateProgress() {
                    var filled = 0;
                    var total = requiredInputs.length;
                    requiredInputs.forEach(function (el) {
                        if (el.value && el.value.trim() !== '') filled++;
                    });
                    var pct = total ? Math.round((filled / total) * 100) : 0;
                    if (progressBar) progressBar.style.width = pct + '%';
                    if (progressPct) progressPct.textContent = pct + '%';
                }

                // ============ Auto-save draft ============
                function saveDraft() {
                    if (!dirty) return;
                    try {
                        var data = {};
                        form.querySelectorAll('input, select, textarea').forEach(function (el) {
                            if (el.name && el.type !== 'password' && el.type !== 'file') {
                                data[el.name] = el.value;
                            }
                        });
                        localStorage.setItem(storageKey, JSON.stringify(data));
                        var badge = document.getElementById('frm-draft-badge');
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
                            var el = form.querySelector('[name="' + name + '"]');
                            if (el && data[name] && el.value === '') {
                                el.value = data[name];
                                any = true;
                            }
                        });
                        if (any) toast('Brouillon restauré', 'info');
                    } catch (e) {}
                }

                function clearDraft() {
                    try { localStorage.removeItem(storageKey); } catch (e) {}
                    var badge = document.getElementById('frm-draft-badge');
                    if (badge) badge.style.display = 'none';
                }

                // ============ Événements ============
                form.addEventListener('input', function () {
                    dirty = true;
                    updateProgress();
                    saveDraft();
                });

                form.addEventListener('change', function () {
                    dirty = true;
                    updateProgress();
                    saveDraft();
                });

                // Compteurs de caractères
                form.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (el) {
                    el.addEventListener('input', function () {
                        var counter = form.querySelector('[data-counter-for="' + el.name + '"]');
                        if (!counter) return;
                        var max = parseInt(el.getAttribute('maxlength'), 10);
                        var len = el.value.length;
                        counter.textContent = len + ' / ' + max;
                        counter.classList.toggle('warning', len > max * 0.8 && len <= max);
                        counter.classList.toggle('danger', len > max * 0.95);
                    });
                });

                // Toggle password
                form.querySelectorAll('.frm-pwd-toggle').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var target = form.querySelector('[name="' + btn.dataset.target + '"]');
                        if (!target) return;
                        target.type = target.type === 'password' ? 'text' : 'password';
                    });
                });

                // ============ Submit ============
                form.addEventListener('submit', function () {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                    clearDraft();
                });

                // ============ Annuler / Reset ============
                if (cancelBtn) cancelBtn.addEventListener('click', function () {
                    if (dirty && !confirm('Abandonner les modifications en cours ?')) return;
                    clearDraft();
                    window.location.href = '{{ url()->previous() }}';
                });

                if (resetBtn) resetBtn.addEventListener('click', function () {
                    if (!confirm('Réinitialiser tous les champs ?')) return;
                    form.reset();
                    clearDraft();
                    dirty = false;
                    updateProgress();
                    toast('Formulaire réinitialisé', 'info');
                });

                // ============ Quit warning ============
                window.addEventListener('beforeunload', function (e) {
                    if (dirty) {
                        e.preventDefault();
                        e.returnValue = '';
                    }
                });

                // ============ Raccourcis clavier ============
                document.addEventListener('keydown', function (e) {
                    // Ctrl+S / Cmd+S pour sauvegarder
                    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                        e.preventDefault();
                        if (!submitBtn.disabled) form.requestSubmit();
                    }
                    // Escape pour annuler
                    if (e.key === 'Escape' && !e.target.matches('input, textarea, select')) {
                        if (cancelBtn) cancelBtn.click();
                    }
                });

                // ============ Focus premier invalide ============
                var firstError = form.querySelector('.frm-input.has-error, .frm-select.has-error, .frm-textarea.has-error');
                if (firstError) {
                    firstError.focus({ preventScroll: true });
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                // ============ Init ============
                restoreDraft();
                updateProgress();
            });
        })();
    </script>
</x-app-layout>