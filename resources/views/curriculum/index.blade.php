<x-app-layout>
    <x-slot name="header">
        <div class="curr-header">
            <div>
                <h2 class="curr-title">Programmes scolaires</h2>
                <p class="curr-subtitle">
                    <span class="curr-total" id="curr-total">{{ $units->total() }}</span>
                    séquence{{ $units->total() > 1 ? 's' : '' }} au total
                    <span id="curr-filtered-info" style="display:none;">
                        · <span id="curr-filtered-count">0</span> affichée(s)
                    </span>
                </p>
            </div>
            <div class="curr-actions">
                <button type="button" class="curr-btn-ghost" id="curr-export" title="Exporter en CSV">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span class="curr-btn-label">Exporter</span>
                </button>
                <button type="button" class="curr-btn-ghost" onclick="window.location.reload()" title="Actualiser">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="curr-btn-label">Actualiser</span>
                </button>
                <a href="{{ route('curriculum.create') }}" class="curr-btn-primary" title="Nouveau (n)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter une séquence
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $pageItems      = $units->getCollection();
        $publishedCount = $pageItems->where('status', 'published')->count();
        $draftCount     = $pageItems->where('status', 'draft')->count();
        $totalHours     = $pageItems->sum('hours');
        $publishRatio   = $pageItems->count() > 0
            ? round($publishedCount / $pageItems->count() * 100)
            : 0;
    @endphp

    <style>
        /* ============ Animations ============ */
        @keyframes currFadeDown { from{opacity:0;transform:translateY(-12px)} to{opacity:1;transform:translateY(0)} }
        @keyframes currFadeUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        @keyframes currShake    { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-6px)} 75%{transform:translateX(6px)} }
        @keyframes currSpin     { to{transform:rotate(360deg)} }
        @keyframes currSlideIn  { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }
        @keyframes currPulse    { 0%,100%{opacity:1} 50%{opacity:0.5} }
        @keyframes currModalIn  { from{opacity:0;transform:scale(0.95) translateY(10px)} to{opacity:1;transform:scale(1) translateY(0)} }
        @keyframes currRing     { from{stroke-dashoffset: 251} }

        /* ============ Header ============ */
        .curr-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
        .curr-title  { font-size:1.5rem; font-weight:700; color:#111827; margin:0; }
        .curr-subtitle { font-size:0.875rem; color:#6b7280; margin:0.25rem 0 0; }
        .curr-total  { font-weight:700; color:#4f46e5; }
        .curr-actions { display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap; }

        /* ============ Boutons ============ */
        .curr-btn-ghost, .curr-btn-primary {
            display:inline-flex; align-items:center; gap:0.5rem;
            padding:0.55rem 0.9rem; border-radius:0.5rem;
            font-size:0.875rem; font-weight:600;
            cursor:pointer; border:none; text-decoration:none;
            transition: all 0.25s ease;
        }
        .curr-btn-ghost { background:#fff; color:#374151; border:1px solid #e5e7eb; }
        .curr-btn-ghost:hover { background:#f9fafb; border-color:#d1d5db; transform:translateY(-1px); }
        .curr-btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color:#fff; box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .curr-btn-primary:hover { transform:translateY(-2px); box-shadow: 0 8px 20px rgba(79,70,229,0.45); }
        @media (max-width:900px) { .curr-btn-label { display: none; } }

        /* ============ KPI + Ratio ============ */
        .curr-dashboard {
            display:grid; grid-template-columns: 1fr auto;
            gap: 1rem; margin-bottom: 1.5rem;
            align-items: stretch;
        }
        @media (max-width: 900px) { .curr-dashboard { grid-template-columns: 1fr; } }

        .curr-kpis {
            display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 0.75rem;
        }
        .curr-kpi {
            background:#fff; border-radius:0.75rem; padding:1rem 1.15rem;
            border:1px solid #f3f4f6;
            display:flex; align-items:center; gap:0.75rem;
            animation: currFadeUp 0.5s cubic-bezier(0.16,1,0.3,1) both;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .curr-kpi:hover { transform: translateY(-3px); box-shadow: 0 12px 30px -15px rgba(0,0,0,0.12); }
        .curr-kpi:nth-child(1){ animation-delay:0.02s }
        .curr-kpi:nth-child(2){ animation-delay:0.08s }
        .curr-kpi:nth-child(3){ animation-delay:0.14s }
        .curr-kpi:nth-child(4){ animation-delay:0.20s }

        .curr-kpi-icon {
            width:42px; height:42px; border-radius:0.65rem;
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .curr-kpi-value { font-size:1.5rem; font-weight:800; color:#111827; line-height:1; margin:0; }
        .curr-kpi-label { font-size:0.75rem; color:#6b7280; margin:0.3rem 0 0; font-weight:500; }

        .curr-ratio-card {
            background: linear-gradient(135deg, #faf5ff, #eef2ff);
            border-radius: 0.75rem; padding: 1rem 1.25rem;
            display: flex; align-items: center; gap: 1rem;
            min-width: 240px;
            border: 1px solid #e0e7ff;
            animation: currFadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.26s both;
        }
        .curr-ratio-svg { flex-shrink: 0; }
        .curr-ratio-svg circle { transition: stroke-dashoffset 1.2s cubic-bezier(0.16,1,0.3,1); }
        .curr-ratio-title { font-size:0.75rem; font-weight:600; color:#4338ca; text-transform:uppercase; letter-spacing:0.05em; margin:0 0 0.3rem; }
        .curr-ratio-value { font-size:1.4rem; font-weight:800; color:#4f46e5; margin:0; }
        .curr-ratio-sub { font-size:0.75rem; color:#6b7280; margin:0.2rem 0 0; }

        /* ============ Flash ============ */
        .curr-flash {
            margin-bottom:1rem; padding:0.9rem 1rem; border-radius:0.6rem;
            font-size:0.875rem; display:flex; align-items:flex-start; gap:0.6rem;
            animation: currFadeDown 0.4s ease both;
        }
        .curr-flash.success { background:#ecfdf5; color:#065f46; border-left:4px solid #10b981; }
        .curr-flash.error   { background:#fef2f2; color:#991b1b; border-left:4px solid #ef4444; animation: currShake 0.5s ease; }

        /* ============ Toolbar ============ */
        .curr-toolbar {
            display:flex; gap:0.75rem; margin-bottom:1rem; flex-wrap:wrap;
            align-items:center; animation: currFadeUp 0.5s ease both;
        }
        .curr-search { flex:1; min-width:220px; position:relative; }
        .curr-search input {
            width:100%; padding:0.7rem 2.5rem 0.7rem 2.6rem;
            border:1px solid #e5e7eb; border-radius:0.6rem;
            font-size:0.9rem; background:#fff; color:#111827; transition:all 0.25s ease;
        }
        .curr-search input:focus { outline:none; border-color:#6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); }
        .curr-search-icon { position:absolute; left:0.85rem; top:50%; transform:translateY(-50%); color:#9ca3af; pointer-events:none; }
        .curr-search-kbd {
            position:absolute; right:0.8rem; top:50%; transform:translateY(-50%);
            padding:2px 6px; background:#f3f4f6; border:1px solid #e5e7eb;
            border-radius:4px; font-size:0.7rem; color:#6b7280; font-family:monospace;
        }
        .curr-search input:focus ~ .curr-search-kbd { display:none; }
        .curr-search-clear {
            position:absolute; right:0.6rem; top:50%; transform:translateY(-50%);
            background:#f3f4f6; border:none; width:24px; height:24px; border-radius:50%;
            cursor:pointer; display:none; align-items:center; justify-content:center;
            color:#6b7280; font-size:14px;
        }
        .curr-search-clear.visible { display: flex; }

        .curr-filter-select {
            padding:0.7rem 2rem 0.7rem 0.85rem;
            border:1px solid #e5e7eb; border-radius:0.6rem;
            font-size:0.875rem; background:#fff; color:#374151;
            cursor:pointer; transition:all 0.2s ease; appearance:none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat:no-repeat; background-position: right 0.5rem center;
            background-size:16px;
        }
        .curr-filter-select:focus { outline:none; border-color:#6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); }

        .curr-view-toggle { display:inline-flex; background:#f3f4f6; border-radius:0.5rem; padding:3px; }
        .curr-view-btn {
            padding:0.4rem 0.7rem; border:none; background:transparent; border-radius:0.4rem;
            cursor:pointer; display:flex; align-items:center; color:#6b7280;
            transition: all 0.2s ease;
        }
        .curr-view-btn.active { background:#fff; color:#4f46e5; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }

        /* ============ Bulk bar ============ */
        .curr-bulk-bar {
            display:none; align-items:center; gap:0.75rem;
            padding:0.75rem 1.25rem; margin-bottom:0.75rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff);
            border:1px solid #c7d2fe; border-radius:0.6rem;
            animation: currFadeDown 0.3s ease;
        }
        .curr-bulk-bar.visible { display: flex; }
        .curr-bulk-count { font-size:0.875rem; font-weight:600; color:#4338ca; }
        .curr-bulk-btn {
            padding:0.4rem 0.75rem; border-radius:0.4rem; border:none;
            font-size:0.8rem; font-weight:600; cursor:pointer;
            display:inline-flex; align-items:center; gap:0.35rem; transition:all 0.2s ease;
        }
        .curr-bulk-danger { background:#dc2626; color:#fff; }
        .curr-bulk-danger:hover { background:#b91c1c; }
        .curr-bulk-neutral { background:#fff; color:#4338ca; border:1px solid #c7d2fe; }
        .curr-bulk-neutral:hover { background:#f5f3ff; }

        /* ============ Card tableau ============ */
        .curr-card {
            background:#fff; border-radius:0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 10px 30px -15px rgba(0,0,0,0.06);
            overflow:hidden; animation: currFadeUp 0.5s ease 0.1s both;
        }
        .curr-table-wrap { overflow-x: auto; }
        .curr-table { width:100%; border-collapse:collapse; }
        .curr-table thead { background:#f9fafb; }
        .curr-table thead th {
            padding:0.85rem 1.25rem; text-align:left;
            font-size:0.7rem; font-weight:700; text-transform:uppercase;
            letter-spacing:0.05em; color:#6b7280; border-bottom:1px solid #e5e7eb;
            user-select:none; white-space:nowrap;
        }
        .curr-table thead th.sortable { cursor:pointer; transition: all 0.2s ease; }
        .curr-table thead th.sortable:hover { color:#4f46e5; background:#f3f4f6; }
        .curr-sort-icon { display:inline-block; margin-left:0.25rem; opacity:0.4; font-size:0.75rem; }
        .curr-sort-icon.active { opacity:1; color:#4f46e5; }

        .curr-table tbody tr {
            border-bottom:1px solid #f3f4f6;
            transition: background 0.2s ease;
            opacity:0; animation: currFadeUp 0.45s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .curr-table tbody tr:hover { background:#f9fafb; }
        .curr-table tbody tr.selected { background:#eef2ff; }
        .curr-table tbody tr:hover .curr-actions-cell { opacity:1; }
        .curr-table tbody td { padding:0.9rem 1.25rem; font-size:0.875rem; color:#374151; }

        .curr-seq-cell { display:flex; align-items:center; gap:0.6rem; }
        .curr-seq-num {
            width:30px; height:30px; border-radius:0.5rem;
            display:flex; align-items:center; justify-content:center;
            background: linear-gradient(135deg,#eef2ff,#fae8ff); color:#4f46e5;
            font-size:0.8rem; font-weight:800; flex-shrink:0;
        }
        .curr-seq-title { font-weight:600; color:#111827; }
        .curr-seq-meta { font-size:0.72rem; color:#9ca3af; margin-top:1px; }

        /* ============ Badges statut ============ */
        .curr-badge {
            display:inline-flex; align-items:center; gap:0.3rem;
            padding:0.25rem 0.65rem; border-radius:999px;
            font-size:0.72rem; font-weight:600;
        }
        .curr-badge-published { background:#ecfdf5; color:#065f46; }
        .curr-badge-draft     { background:#fef3c7; color:#92400e; }
        .curr-badge-dot { width:6px; height:6px; border-radius:50%; }
        .curr-badge-published .curr-badge-dot { background:#10b981; }
        .curr-badge-draft .curr-badge-dot { background:#f59e0b; animation: currPulse 1.8s infinite; }

        /* ============ Actions ============ */
        .curr-actions-cell { text-align:right; opacity:0.6; transition:opacity 0.2s ease; }
        .curr-action-btn {
            display:inline-flex; align-items:center; gap:0.35rem;
            padding:0.35rem 0.65rem; border-radius:0.4rem;
            font-size:0.8rem; font-weight:600; text-decoration:none;
            transition:all 0.2s ease; border:none; cursor:pointer; background:transparent;
        }
        .curr-action-edit { color:#4f46e5; }
        .curr-action-edit:hover { background:#eef2ff; color:#3730a3; }
        .curr-action-delete { color:#dc2626; }
        .curr-action-delete:hover { background:#fee2e2; color:#991b1b; }
        .curr-action-inline { display: inline; }

        /* ============ Cartes view ============ */
        .curr-cards-view {
            display:none;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap:1rem; padding:1.5rem;
        }
        .curr-cards-view.active { display:grid; }
        .curr-card-item {
            background:#fff; border:1px solid #e5e7eb; border-radius:0.75rem;
            padding:1.1rem; transition:all 0.25s ease;
            animation: currFadeUp 0.4s ease both;
        }
        .curr-card-item:hover { transform:translateY(-3px); box-shadow:0 12px 24px -10px rgba(0,0,0,0.12); border-color:#c7d2fe; }
        .curr-card-head { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:0.75rem; gap:0.5rem; }
        .curr-card-meta { display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:0.75rem; }
        .curr-card-meta span {
            padding: 0.2rem 0.5rem; border-radius: 0.35rem;
            background: #f3f4f6; color: #6b7280; font-size: 0.72rem; font-weight: 500;
        }
        .curr-card-actions { display:flex; gap:0.5rem; margin-top:0.75rem; padding-top:0.75rem; border-top:1px solid #f3f4f6; }

        /* ============ Empty ============ */
        .curr-empty { padding:3rem 1.5rem; text-align:center; animation: currFadeUp 0.5s ease both; }
        .curr-empty-icon {
            width:64px; height:64px; margin:0 auto 1rem;
            display:flex; align-items:center; justify-content:center; border-radius:50%;
            background: linear-gradient(135deg,#eef2ff,#fae8ff); color:#6366f1;
        }
        .curr-empty h3 { font-size:1.05rem; font-weight:600; color:#111827; margin:0 0 0.4rem; }
        .curr-empty p  { font-size:0.9rem; color:#6b7280; margin:0 0 1.25rem; }

        /* ============ Footer ============ */
        .curr-footer {
            display:flex; justify-content:space-between; align-items:center;
            padding:1rem 1.5rem; border-top:1px solid #e5e7eb; flex-wrap:wrap; gap:1rem;
        }
        .curr-footer-info { font-size:0.85rem; color:#6b7280; }

        /* ============ Toast ============ */
        .curr-toast-container {
            position:fixed; top:20px; right:20px; z-index:9999;
            display:flex; flex-direction:column; gap:0.5rem;
        }
        .curr-toast {
            padding:0.85rem 1.1rem; border-radius:0.6rem; background:#111827;
            color:#fff; font-size:0.875rem; font-weight:500;
            box-shadow:0 10px 30px -5px rgba(0,0,0,0.3);
            animation: currSlideIn 0.4s cubic-bezier(0.16,1,0.3,1);
            display:flex; align-items:center; gap:0.6rem;
        }
        .curr-toast.success { background:#059669; }
        .curr-toast.error   { background:#dc2626; }
        .curr-toast.info    { background:#2563eb; }

        /* ============ Modal confirmation ============ */
        .curr-modal-overlay {
            position:fixed; inset:0; background:rgba(17,24,39,0.5); backdrop-filter:blur(4px);
            display:none; align-items:center; justify-content:center; z-index:9998;
            padding:1rem;
        }
        .curr-modal-overlay.visible { display: flex; }
        .curr-modal {
            background:#fff; border-radius:0.9rem; padding:1.75rem;
            max-width:440px; width:100%;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);
            animation: currModalIn 0.35s cubic-bezier(0.16,1,0.3,1);
            text-align:center;
        }
        .curr-modal-icon {
            width:56px; height:56px; border-radius:50%;
            background:#fee2e2; color:#dc2626;
            display:flex; align-items:center; justify-content:center; margin:0 auto 1rem;
        }
        .curr-modal-title { font-size:1.1rem; font-weight:700; color:#111827; margin:0 0 0.5rem; }
        .curr-modal-text  { font-size:0.9rem; color:#6b7280; margin:0 0 1.5rem; }
        .curr-modal-text strong { color:#111827; }
        .curr-modal-actions { display:flex; gap:0.6rem; justify-content:center; }
        .curr-modal-btn {
            padding:0.65rem 1.4rem; border-radius:0.6rem; font-size:0.875rem; font-weight:600;
            cursor:pointer; border:none; transition:all 0.2s ease;
        }
        .curr-modal-cancel { background:#f3f4f6; color:#374151; }
        .curr-modal-cancel:hover { background:#e5e7eb; }
        .curr-modal-confirm { background:#dc2626; color:#fff; box-shadow: 0 4px 12px rgba(220,38,38,0.35); }
        .curr-modal-confirm:hover { background:#b91c1c; transform: translateY(-1px); }

        /* ============ Scroll top ============ */
        .curr-scroll-top {
            position:fixed; bottom:24px; right:24px; z-index:50;
            width:44px; height:44px; border-radius:50%;
            background: linear-gradient(135deg,#4f46e5,#7c3aed);
            color:#fff; border:none; cursor:pointer;
            display:none; align-items:center; justify-content:center;
            box-shadow:0 6px 20px rgba(79,70,229,0.4);
            transition:all 0.3s ease;
        }
        .curr-scroll-top.visible { display: flex; }
        .curr-scroll-top:hover { transform:translateY(-3px) scale(1.05); }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-2 px-4 sm:px-6 lg:px-8">

            {{-- Flash --}}
            @if (session('status'))
                <div class="curr-flash success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="curr-flash error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- KPI + Ratio --}}
            <div class="curr-dashboard">
                <div class="curr-kpis">
                    <div class="curr-kpi">
                        <div class="curr-kpi-icon" style="background:#eef2ff;color:#4f46e5;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <p class="curr-kpi-value">{{ $units->total() }}</p>
                            <p class="curr-kpi-label">Total séquences</p>
                        </div>
                    </div>
                    <div class="curr-kpi">
                        <div class="curr-kpi-icon" style="background:#ecfdf5;color:#10b981;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="curr-kpi-value">{{ $publishedCount }}</p>
                            <p class="curr-kpi-label">Publiées</p>
                        </div>
                    </div>
                    <div class="curr-kpi">
                        <div class="curr-kpi-icon" style="background:#fef3c7;color:#f59e0b;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="curr-kpi-value">{{ $draftCount }}</p>
                            <p class="curr-kpi-label">Brouillons</p>
                        </div>
                    </div>
                    <div class="curr-kpi">
                        <div class="curr-kpi-icon" style="background:#dbeafe;color:#2563eb;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="curr-kpi-value">{{ $totalHours ?: '—' }}<span style="font-size:0.9rem;">{{ $totalHours ? ' h' : '' }}</span></p>
                            <p class="curr-kpi-label">Heures totales</p>
                        </div>
                    </div>
                </div>

                {{-- Ratio donut --}}
                <div class="curr-ratio-card">
                    <svg class="curr-ratio-svg" width="80" height="80" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#e5e7eb" stroke-width="8"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="url(#ratioGrad)" stroke-width="8"
                                stroke-linecap="round"
                                stroke-dasharray="251"
                                stroke-dashoffset="{{ 251 - (251 * $publishRatio / 100) }}"
                                transform="rotate(-90 50 50)">
                            <animate attributeName="stroke-dashoffset"
                                     from="251"
                                     to="{{ 251 - (251 * $publishRatio / 100) }}"
                                     dur="1.2s"
                                     fill="freeze"
                                     calcMode="spline"
                                     keySplines="0.16 1 0.3 1"/>
                        </circle>
                        <defs>
                            <linearGradient id="ratioGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#4f46e5"/>
                                <stop offset="100%" stop-color="#7c3aed"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div>
                        <p class="curr-ratio-title">Progression</p>
                        <p class="curr-ratio-value">{{ $publishRatio }}%</p>
                        <p class="curr-ratio-sub">{{ $publishedCount }} publiée(s) / {{ $pageItems->count() }}</p>
                    </div>
                </div>
            </div>

            {{-- Toolbar --}}
            <div class="curr-toolbar">
                <div class="curr-search">
                    <svg class="curr-search-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="curr-search" placeholder="Rechercher une séquence, matière, classe…" autocomplete="off">
                    <span class="curr-search-kbd">/</span>
                    <button type="button" id="curr-search-clear" class="curr-search-clear" title="Effacer">×</button>
                </div>

                <select class="curr-filter-select" id="curr-filter-status">
                    <option value="">Tous les statuts</option>
                    <option value="published">Publiées</option>
                    <option value="draft">Brouillons</option>
                </select>

                <select class="curr-filter-select" id="curr-filter-class">
                    <option value="">Toutes les classes</option>
                </select>

                <select class="curr-filter-select" id="curr-filter-subject">
                    <option value="">Toutes les matières</option>
                </select>

                <div class="curr-view-toggle">
                    <button class="curr-view-btn active" data-view="table" title="Vue tableau">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                    </button>
                    <button class="curr-view-btn" data-view="cards" title="Vue cartes">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Bulk bar --}}
            <div class="curr-bulk-bar" id="curr-bulk-bar">
                <span class="curr-bulk-count"><span id="curr-bulk-n">0</span> sélectionnée(s)</span>
                <button class="curr-bulk-btn curr-bulk-danger" id="curr-bulk-delete">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Supprimer
                </button>
                <button class="curr-bulk-btn curr-bulk-neutral" id="curr-bulk-export">Exporter</button>
                <button class="curr-bulk-btn curr-bulk-neutral" id="curr-bulk-clear">Annuler</button>
            </div>

            {{-- Carte tableau --}}
            <div class="curr-card" id="curr-card">
                <div class="curr-table-wrap" id="curr-table-wrap">
                    <table class="curr-table" id="curr-table">
                        <thead>
                            <tr>
                                <th style="width:40px; padding-left:1.25rem;">
                                    <input type="checkbox" id="curr-check-all" style="width:16px;height:16px;accent-color:#4f46e5;cursor:pointer;">
                                </th>
                                <th class="sortable" data-sort="sequence">
                                    Séquence <span class="curr-sort-icon">↕</span>
                                </th>
                                <th class="sortable" data-sort="period">
                                    Période <span class="curr-sort-icon">↕</span>
                                </th>
                                <th class="sortable" data-sort="classroom">
                                    Classe <span class="curr-sort-icon">↕</span>
                                </th>
                                <th class="sortable" data-sort="subject">
                                    Matière <span class="curr-sort-icon">↕</span>
                                </th>
                                <th class="sortable" data-sort="schoolyear">
                                    Année <span class="curr-sort-icon">↕</span>
                                </th>
                                <th class="sortable" data-sort="hours">
                                    Durée <span class="curr-sort-icon">↕</span>
                                </th>
                                <th class="sortable" data-sort="status">
                                    Statut <span class="curr-sort-icon">↕</span>
                                </th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="curr-tbody">
                            @forelse ($units as $i => $unit)
                                @php
                                    $isPublished = $unit->status === 'published';
                                    $rowData = [
                                        'sequence'   => $unit->sequence,
                                        'title'      => $unit->title,
                                        'period'     => $unit->period,
                                        'classroom'  => $unit->classroom->name ?? '—',
                                        'subject'    => $unit->subject->name ?? '—',
                                        'schoolyear' => $unit->schoolYear->name ?? '—',
                                        'hours'      => $unit->hours,
                                        'status'     => $unit->status,
                                    ];
                                @endphp
                                <tr class="curr-row"
                                    data-status="{{ $unit->status }}"
                                    data-class="{{ $unit->classroom->name ?? '' }}"
                                    data-subject="{{ $unit->subject->name ?? '' }}"
                                    data-year="{{ $unit->schoolYear->name ?? '' }}"
                                    data-row='@json($rowData)'
                                    data-edit-url="{{ route('curriculum.edit', $unit) }}"
                                    data-delete-url="{{ route('curriculum.destroy', $unit) }}"
                                    data-label="{{ $unit->sequence }}. {{ $unit->title }}"
                                    style="animation-delay: {{ min(0.6, 0.03 * $i) }}s">
                                    <td style="padding-left:1.25rem;">
                                        <input type="checkbox" class="curr-row-check"
                                               style="width:16px;height:16px;accent-color:#4f46e5;cursor:pointer;">
                                    </td>
                                    <td data-col="sequence">
                                        <div class="curr-seq-cell">
                                            <div class="curr-seq-num">{{ $unit->sequence }}</div>
                                            <div>
                                                <div class="curr-seq-title">{{ $unit->title }}</div>
                                                <div class="curr-seq-meta">Séq. {{ $unit->sequence }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-col="period">{{ $unit->period }}</td>
                                    <td data-col="classroom">{{ $unit->classroom->name ?? '—' }}</td>
                                    <td data-col="subject">{{ $unit->subject->name ?? '—' }}</td>
                                    <td data-col="schoolyear">{{ $unit->schoolYear->name ?? '—' }}</td>
                                    <td data-col="hours">
                                        @if ($unit->hours)
                                            <span style="display:inline-flex;align-items:center;gap:0.3rem;color:#374151;">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                {{ $unit->hours }} h
                                            </span>
                                        @else
                                            <span style="color:#9ca3af;">—</span>
                                        @endif
                                    </td>
                                    <td data-col="status">
                                        <span class="curr-badge {{ $isPublished ? 'curr-badge-published' : 'curr-badge-draft' }}">
                                            <span class="curr-badge-dot"></span>
                                            {{ $isPublished ? 'Publié' : 'Brouillon' }}
                                        </span>
                                    </td>
                                    <td class="curr-actions-cell">
                                        <a href="{{ route('curriculum.edit', $unit) }}" class="curr-action-btn curr-action-edit">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Modifier
                                        </a>
                                        <form method="POST" action="{{ route('curriculum.destroy', $unit) }}"
                                              class="curr-action-inline curr-delete-form" data-label="{{ $unit->sequence }}. {{ $unit->title }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="curr-action-btn curr-action-delete">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="curr-empty">
                                            <div class="curr-empty-icon">
                                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                            </div>
                                            <h3>Aucune séquence de programme</h3>
                                            <p>Commencez par en ajouter une pour organiser vos cours.</p>
                                            <a href="{{ route('curriculum.create') }}" class="curr-btn-primary" style="display:inline-flex;">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Ajouter une séquence
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Vue cartes --}}
                <div class="curr-cards-view" id="curr-cards-view"></div>

                <div id="curr-no-results" style="display:none; padding:2rem 1.5rem; text-align:center; color:#6b7280; font-size:0.9rem;">
                    Aucun résultat pour cette recherche.
                </div>

                @if ($units->hasPages())
                    <div class="curr-footer">
                        <div class="curr-footer-info">
                            Affichage de <strong>{{ $units->firstItem() }}</strong> à <strong>{{ $units->lastItem() }}</strong> sur <strong>{{ $units->total() }}</strong>
                        </div>
                    </div>
                    <div style="padding: 0 1.5rem 1rem;">{{ $units->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div class="curr-toast-container" id="curr-toast-container"></div>

    {{-- Modal suppression --}}
    <div class="curr-modal-overlay" id="curr-modal-overlay">
        <div class="curr-modal">
            <div class="curr-modal-icon">
                <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="curr-modal-title">Confirmer la suppression</h3>
            <p class="curr-modal-text" id="curr-modal-text">
                Voulez-vous vraiment supprimer cette séquence ?
            </p>
            <div class="curr-modal-actions">
                <button class="curr-modal-btn curr-modal-cancel" id="curr-modal-cancel">Annuler</button>
                <button class="curr-modal-btn curr-modal-confirm" id="curr-modal-confirm">Supprimer</button>
            </div>
        </div>
    </div>

    {{-- Scroll top --}}
    <button class="curr-scroll-top" id="curr-scroll-top" title="Retour en haut">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

    <script>
        (function () {
            'use strict';
            function ready(fn) { document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn); }

            ready(function () {
                var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
                var rows = Array.from(document.querySelectorAll('.curr-row'));

                // ============ Toast ============
                function toast(msg, type) {
                    type = type || 'info';
                    var c = document.getElementById('curr-toast-container');
                    if (!c) return;
                    var t = document.createElement('div');
                    t.className = 'curr-toast ' + type;
                    t.textContent = msg;
                    c.appendChild(t);
                    setTimeout(function () {
                        t.style.opacity = '0'; t.style.transition = 'opacity 0.3s';
                        setTimeout(function () { t.remove(); }, 300);
                    }, 2800);
                }

                // ============ Filtres dynamiques (classes / matières) ============
                var classSel   = document.getElementById('curr-filter-class');
                var subjectSel = document.getElementById('curr-filter-subject');

                function buildFilterOptions() {
                    var classes = new Set(), subjects = new Set();
                    rows.forEach(function (tr) {
                        if (tr.dataset.class) classes.add(tr.dataset.class);
                        if (tr.dataset.subject) subjects.add(tr.dataset.subject);
                    });
                    Array.from(classes).sort().forEach(function (c) {
                        var opt = document.createElement('option');
                        opt.value = c; opt.textContent = c;
                        classSel.appendChild(opt);
                    });
                    Array.from(subjects).sort().forEach(function (s) {
                        var opt = document.createElement('option');
                        opt.value = s; opt.textContent = s;
                        subjectSel.appendChild(opt);
                    });
                }
                buildFilterOptions();

                // ============ Filtrage ============
                var input         = document.getElementById('curr-search');
                var clear         = document.getElementById('curr-search-clear');
                var statusSel     = document.getElementById('curr-filter-status');
                var noRes         = document.getElementById('curr-no-results');
                var filteredInfo  = document.getElementById('curr-filtered-info');
                var filteredCount = document.getElementById('curr-filtered-count');

                function applyFilter() {
                    var q       = (input.value || '').trim().toLowerCase();
                    var status  = statusSel.value;
                    var klass   = classSel.value;
                    var subject = subjectSel.value;
                    var visible = 0;

                    rows.forEach(function (tr) {
                        var textMatch = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
                        var statusMatch = !status || tr.dataset.status === status;
                        var classMatch = !klass || tr.dataset.class === klass;
                        var subjectMatch = !subject || tr.dataset.subject === subject;
                        var match = textMatch && statusMatch && classMatch && subjectMatch;
                        tr.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });

                    if (noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
                    clear.classList.toggle('visible', q.length > 0);

                    if (filteredInfo && filteredCount) {
                        if (q || status || klass || subject) {
                            filteredInfo.style.display = 'inline';
                            filteredCount.textContent = visible;
                        } else {
                            filteredInfo.style.display = 'none';
                        }
                    }
                    if (document.getElementById('curr-cards-view').classList.contains('active')) {
                        buildCards();
                    }
                }

                var timer;
                input.addEventListener('input', function () {
                    clearTimeout(timer);
                    timer = setTimeout(applyFilter, 200);
                });
                clear.addEventListener('click', function () {
                    input.value = ''; applyFilter(); input.focus();
                });
                statusSel.addEventListener('change', applyFilter);
                classSel.addEventListener('change', applyFilter);
                subjectSel.addEventListener('change', applyFilter);

                // ============ Tri ============
                var sortState = { col: null, dir: 1 };
                document.querySelectorAll('.curr-table th.sortable').forEach(function (th) {
                    th.addEventListener('click', function () {
                        var col = th.dataset.sort;
                        if (sortState.col === col) sortState.dir *= -1;
                        else { sortState.col = col; sortState.dir = 1; }

                        document.querySelectorAll('.curr-sort-icon').forEach(function (i) {
                            i.classList.remove('active');
                            i.textContent = '↕';
                        });
                        var icon = th.querySelector('.curr-sort-icon');
                        icon.classList.add('active');
                        icon.textContent = sortState.dir === 1 ? '↑' : '↓';

                        var tbody = document.getElementById('curr-tbody');
                        var rowsArr = Array.from(tbody.querySelectorAll('.curr-row'));
                        rowsArr.sort(function (a, b) {
                            var av = a.querySelector('[data-col="' + col + '"]').textContent.trim();
                            var bv = b.querySelector('[data-col="' + col + '"]').textContent.trim();
                            return av.localeCompare(bv, 'fr', { numeric: true }) * sortState.dir;
                        });
                        rowsArr.forEach(function (r) { tbody.appendChild(r); });
                    });
                });

                // ============ Sélection multiple ============
                var checkAll = document.getElementById('curr-check-all');
                var bulkBar  = document.getElementById('curr-bulk-bar');
                var bulkN    = document.getElementById('curr-bulk-n');

                function updateBulk() {
                    var checks = document.querySelectorAll('.curr-row-check:checked');
                    bulkBar.classList.toggle('visible', checks.length > 0);
                    bulkN.textContent = checks.length;
                    document.querySelectorAll('.curr-row-check').forEach(function (c) {
                        c.closest('tr').classList.toggle('selected', c.checked);
                    });
                }
                document.addEventListener('change', function (e) {
                    if (e.target.matches('.curr-row-check')) updateBulk();
                });
                checkAll.addEventListener('change', function () {
                    document.querySelectorAll('.curr-row-check').forEach(function (c) {
                        c.checked = checkAll.checked;
                    });
                    updateBulk();
                });
                document.getElementById('curr-bulk-clear').addEventListener('click', function () {
                    document.querySelectorAll('.curr-row-check').forEach(function (c) { c.checked = false; });
                    checkAll.checked = false;
                    updateBulk();
                });

                // ============ Export CSV ============
                function exportRows(onlySelected) {
                    var headers = ['Séquence','Titre','Période','Classe','Matière','Année','Durée','Statut'];
                    var csv = [headers.join(';')];
                    document.querySelectorAll('.curr-row').forEach(function (tr) {
                        if (tr.style.display === 'none') return;
                        if (onlySelected && !tr.querySelector('.curr-row-check').checked) return;
                        var data = JSON.parse(tr.dataset.row);
                        var line = [
                            data.sequence,
                            data.title,
                            data.period,
                            data.classroom,
                            data.subject,
                            data.schoolyear,
                            data.hours || '',
                            data.status === 'published' ? 'Publié' : 'Brouillon'
                        ].map(function (v) {
                            return '"' + String(v).replace(/"/g, '""') + '"';
                        });
                        csv.push(line.join(';'));
                    });
                    var blob = new Blob(['\ufeff' + csv.join('\n')], { type: 'text/csv;charset=utf-8' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'programmes-' + new Date().toISOString().slice(0, 10) + '.csv';
                    a.click();
                    URL.revokeObjectURL(url);
                    toast('Export CSV généré', 'success');
                }
                document.getElementById('curr-export').addEventListener('click', function () { exportRows(false); });
                document.getElementById('curr-bulk-export').addEventListener('click', function () { exportRows(true); });

                // ============ Suppression : modal custom ============
                var modalOverlay = document.getElementById('curr-modal-overlay');
                var modalText = document.getElementById('curr-modal-text');
                var pendingForm = null;
                var pendingAction = null; // 'single' | 'bulk'

                function openModal(text, action) {
                    pendingAction = action;
                    modalText.innerHTML = text;
                    modalOverlay.classList.add('visible');
                }
                function closeModal() {
                    pendingAction = null;
                    pendingForm = null;
                    modalOverlay.classList.remove('visible');
                }
                document.getElementById('curr-modal-cancel').addEventListener('click', closeModal);
                modalOverlay.addEventListener('click', function (e) {
                    if (e.target === modalOverlay) closeModal();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && modalOverlay.classList.contains('visible')) closeModal();
                });

                // Intercepte les submits individuels
                document.querySelectorAll('.curr-delete-form').forEach(function (form) {
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        pendingForm = form;
                        openModal(
                            'Voulez-vous vraiment supprimer la séquence <strong>' +
                            (form.dataset.label || 'cette séquence') + '</strong> ? Cette action est irréversible.',
                            'single'
                        );
                    });
                });

                // Bulk delete
                document.getElementById('curr-bulk-delete').addEventListener('click', function () {
                    var n = document.querySelectorAll('.curr-row-check:checked').length;
                    if (n === 0) return;
                    openModal(
                        'Voulez-vous vraiment supprimer <strong>' + n + ' séquence(s)</strong> ? Cette action est irréversible.',
                        'bulk'
                    );
                });

                // Confirm
                document.getElementById('curr-modal-confirm').addEventListener('click', function () {
                    if (pendingAction === 'single' && pendingForm) {
                        pendingForm.submit();
                    } else if (pendingAction === 'bulk') {
                        var selected = Array.from(document.querySelectorAll('.curr-row-check:checked'))
                            .map(function (c) { return c.closest('tr'); });
                        var urls = selected.map(function (tr) { return tr.dataset.deleteUrl; });
                        closeModal();

                        // Suppression séquentielle via fetch
                        (async function () {
                            var ok = 0;
                            for (var i = 0; i < urls.length; i++) {
                                try {
                                    var res = await fetch(urls[i], {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': csrfToken,
                                            'Accept': 'application/json',
                                            'X-Requested-With': 'XMLHttpRequest'
                                        },
                                        credentials: 'same-origin'
                                    });
                                    if (res.ok || res.status === 302 || res.redirected) ok++;
                                } catch (e) {}
                            }
                            toast(ok + ' séquence(s) supprimée(s). Rechargement…', 'success');
                            setTimeout(function () { window.location.reload(); }, 800);
                        })();
                    }
                });

                // ============ Vue cartes ============
                var viewBtns   = document.querySelectorAll('.curr-view-btn');
                var cardsView  = document.getElementById('curr-cards-view');
                var tableWrap  = document.getElementById('curr-table-wrap');

                function buildCards() {
                    cardsView.innerHTML = '';
                    rows.forEach(function (tr) {
                        if (tr.style.display === 'none') return;
                        var data = JSON.parse(tr.dataset.row);
                        var card = document.createElement('div');
                        card.className = 'curr-card-item';
                        card.innerHTML =
                            '<div class="curr-card-head">' +
                                '<div style="display:flex;gap:0.6rem;align-items:center;min-width:0;">' +
                                    '<div class="curr-seq-num">' + data.sequence + '</div>' +
                                    '<div style="min-width:0;">' +
                                        '<div style="font-weight:600;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + data.title + '</div>' +
                                        '<div style="font-size:0.72rem;color:#9ca3af;">' + data.period + '</div>' +
                                    '</div>' +
                                '</div>' +
                                '<span class="curr-badge ' + (data.status === 'published' ? 'curr-badge-published' : 'curr-badge-draft') + '">' +
                                    '<span class="curr-badge-dot"></span>' +
                                    (data.status === 'published' ? 'Publié' : 'Brouillon') +
                                '</span>' +
                            '</div>' +
                            '<div class="curr-card-meta">' +
                                '<span>🏫 ' + data.classroom + '</span>' +
                                '<span>📚 ' + data.subject + '</span>' +
                                '<span>📅 ' + data.schoolyear + '</span>' +
                                (data.hours ? '<span>⏱ ' + data.hours + ' h</span>' : '') +
                            '</div>' +
                            '<div class="curr-card-actions">' +
                                '<a href="' + tr.dataset.editUrl + '" class="curr-action-btn curr-action-edit">✏️ Modifier</a>' +
                            '</div>';
                        cardsView.appendChild(card);
                    });
                }

                viewBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        viewBtns.forEach(function (b) { b.classList.remove('active'); });
                        btn.classList.add('active');
                        var view = btn.dataset.view;
                        if (view === 'cards') {
                            tableWrap.style.display = 'none';
                            cardsView.classList.add('active');
                            buildCards();
                        } else {
                            tableWrap.style.display = '';
                            cardsView.classList.remove('active');
                        }
                    });
                });

                // ============ Raccourcis clavier ============
                document.addEventListener('keydown', function (e) {
                    if (e.target.matches('input, textarea, select')) {
                        if (e.key === 'Escape' && e.target === input) {
                            input.value = ''; applyFilter(); input.blur();
                        }
                        return;
                    }
                    if (e.key === '/') { e.preventDefault(); input.focus(); }
                    if (e.key === 'n') { e.preventDefault(); window.location.href = '{{ route('curriculum.create') }}'; }
                    if (e.key === 'Escape') {
                        document.querySelectorAll('.curr-row-check').forEach(function (c) { c.checked = false; });
                        checkAll.checked = false;
                        updateBulk();
                    }
                });

                // ============ Scroll top ============
                var scrollBtn = document.getElementById('curr-scroll-top');
                window.addEventListener('scroll', function () {
                    scrollBtn.classList.toggle('visible', window.scrollY > 400);
                });
                scrollBtn.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });
        })();
    </script>
</x-app-layout>