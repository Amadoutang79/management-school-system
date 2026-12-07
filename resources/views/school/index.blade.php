<x-app-layout>
    <x-slot name="header">
        <div class="idx-header">
            <div>
                <h2 class="idx-title">{{ $title }}</h2>
                <p class="idx-subtitle">
                    <span class="idx-total" id="idx-total">{{ $rows->total() }}</span>
                    élément{{ $rows->total() > 1 ? 's' : '' }} au total
                    <span id="idx-filtered-info" style="display:none;">
                        · <span id="idx-filtered-count">0</span> affiché(s)
                    </span>
                </p>
            </div>
            <div class="idx-actions">
                <button type="button" class="idx-btn-ghost" id="idx-export" title="Exporter en CSV">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span class="idx-btn-label">Exporter</span>
                </button>
                <button type="button" class="idx-btn-ghost" onclick="window.location.reload()" title="Actualiser">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="idx-btn-label">Actualiser</span>
                </button>
                <a href="{{ route($createRoute) }}" class="idx-btn-primary" title="Nouveau (n)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        /* ============ Animations ============ */
        @keyframes idxFadeDown { from{opacity:0;transform:translateY(-12px)} to{opacity:1;transform:translateY(0)} }
        @keyframes idxFadeUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        @keyframes idxShake    { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-6px)} 75%{transform:translateX(6px)} }
        @keyframes idxSpin     { to{transform:rotate(360deg)} }
        @keyframes idxPulse    { 0%,100%{opacity:1} 50%{opacity:0.5} }
        @keyframes idxSlideIn  { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }

        /* ============ Header ============ */
        .idx-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .idx-title  { font-size: 1.5rem; font-weight: 700; color: #111827; margin: 0; }
        .idx-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.25rem 0 0; }
        .idx-total  { font-weight: 700; color: #4f46e5; }
        .idx-actions { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }

        /* ============ Boutons ============ */
        .idx-btn-ghost, .idx-btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.55rem 0.9rem; border-radius: 0.5rem;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer; border: none; text-decoration: none;
            transition: all 0.25s ease;
        }
        .idx-btn-ghost { background:#fff; color:#374151; border:1px solid #e5e7eb; }
        .idx-btn-ghost:hover { background:#f9fafb; border-color:#d1d5db; transform:translateY(-1px); }
        .idx-btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        .idx-btn-primary:hover { transform:translateY(-2px); box-shadow: 0 8px 20px rgba(79, 70, 229, 0.45); }
        @media (max-width:900px) { .idx-btn-label { display: none; } }

        /* ============ KPI cards ============ */
        .idx-kpis {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .idx-kpi {
            background: #fff; border-radius: 0.75rem; padding: 1.1rem 1.25rem;
            border: 1px solid #f3f4f6;
            display: flex; align-items: center; gap: 0.9rem;
            animation: idxFadeUp 0.5s cubic-bezier(0.16,1,0.3,1) both;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .idx-kpi:hover { transform: translateY(-3px); box-shadow: 0 12px 30px -15px rgba(0,0,0,0.12); }
        .idx-kpi:nth-child(1){ animation-delay:0.02s } .idx-kpi:nth-child(2){ animation-delay:0.06s }
        .idx-kpi:nth-child(3){ animation-delay:0.10s } .idx-kpi:nth-child(4){ animation-delay:0.14s }
        .idx-kpi-icon {
            width: 46px; height: 46px; border-radius: 0.7rem;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .idx-kpi-value { font-size: 1.6rem; font-weight: 800; color:#111827; line-height: 1; margin: 0; }
        .idx-kpi-label { font-size: 0.8rem; color: #6b7280; margin: 0.25rem 0 0; }
        .idx-kpi-trend { font-size: 0.75rem; font-weight: 600; margin: 0.25rem 0 0; }
        .idx-kpi-trend.up { color: #10b981; }
        .idx-kpi-trend.down { color: #ef4444; }

        /* ============ Flash ============ */
        .idx-flash {
            margin-bottom: 1rem; padding: 0.9rem 1rem; border-radius: 0.6rem;
            font-size: 0.875rem; display: flex; align-items: flex-start; gap: 0.6rem;
            animation: idxFadeDown 0.4s ease both;
        }
        .idx-flash.success { background:#ecfdf5; color:#065f46; border-left:4px solid #10b981; }
        .idx-flash.error   { background:#fef2f2; color:#991b1b; border-left:4px solid #ef4444; animation: idxShake 0.5s ease; }

        /* ============ Toolbar ============ */
        .idx-toolbar {
            display: flex; gap: 0.75rem; margin-bottom: 1rem; flex-wrap: wrap;
            align-items: center;
            animation: idxFadeUp 0.5s ease both;
        }
        .idx-search { flex:1; min-width:240px; position:relative; }
        .idx-search input {
            width:100%; padding:0.7rem 2.5rem 0.7rem 2.6rem;
            border:1px solid #e5e7eb; border-radius:0.6rem;
            font-size:0.9rem; background:#fff; color:#111827; transition:all 0.25s ease;
        }
        .idx-search input:focus { outline:none; border-color:#6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); }
        .idx-search-icon { position:absolute; left:0.85rem; top:50%; transform:translateY(-50%); color:#9ca3af; pointer-events:none; }
        .idx-search-clear {
            position:absolute; right:0.6rem; top:50%; transform:translateY(-50%);
            background:#f3f4f6; border:none; width:24px; height:24px; border-radius:50%;
            cursor:pointer; display:none; align-items:center; justify-content:center;
            color:#6b7280; font-size:14px;
        }
        .idx-search-clear.visible { display: flex; }
        .idx-search-spinner {
            position: absolute; right: 2.5rem; top: 50%; transform: translateY(-50%);
            width: 14px; height: 14px; border: 2px solid #e5e7eb; border-top-color: #6366f1;
            border-radius: 50%; animation: idxSpin 0.6s linear infinite; display: none;
        }
        .idx-search-spinner.visible { display: block; }
        .idx-search-kbd {
            position: absolute; right: 2.4rem; top: 50%; transform: translateY(-50%);
            padding: 2px 6px; background: #f3f4f6; border: 1px solid #e5e7eb;
            border-radius: 4px; font-size: 0.7rem; color: #6b7280; font-family: monospace;
        }
        .idx-search input:focus + .idx-search-kbd { display: none; }

        /* ============ Filtres ============ */
        .idx-filter-select {
            padding: 0.7rem 2rem 0.7rem 0.85rem;
            border: 1px solid #e5e7eb; border-radius: 0.6rem;
            font-size: 0.875rem; background: #fff; color: #374151;
            cursor: pointer; transition: all 0.2s ease;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 0.5rem center;
            background-size: 16px;
        }
        .idx-filter-select:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); }

        .idx-view-toggle {
            display: inline-flex; background: #f3f4f6; border-radius: 0.5rem; padding: 3px;
        }
        .idx-view-btn {
            padding: 0.4rem 0.7rem; border: none; background: transparent; border-radius: 0.4rem;
            cursor: pointer; display: flex; align-items: center; color: #6b7280;
            transition: all 0.2s ease;
        }
        .idx-view-btn.active { background: #fff; color: #4f46e5; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }

        /* ============ Barre de sélection ============ */
        .idx-bulk-bar {
            display: none; align-items: center; gap: 0.75rem;
            padding: 0.75rem 1.25rem; margin-bottom: 0.75rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff);
            border: 1px solid #c7d2fe; border-radius: 0.6rem;
            animation: idxFadeDown 0.3s ease;
        }
        .idx-bulk-bar.visible { display: flex; }
        .idx-bulk-count { font-size: 0.875rem; font-weight: 600; color: #4338ca; }
        .idx-bulk-btn {
            padding: 0.4rem 0.75rem; border-radius: 0.4rem; border: none;
            font-size: 0.8rem; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 0.35rem;
            transition: all 0.2s ease;
        }
        .idx-bulk-danger { background: #dc2626; color: #fff; }
        .idx-bulk-danger:hover { background: #b91c1c; }
        .idx-bulk-neutral { background: #fff; color: #4338ca; border: 1px solid #c7d2fe; }
        .idx-bulk-neutral:hover { background: #f5f3ff; }

        /* ============ Carte tableau ============ */
        .idx-card {
            background:#fff; border-radius:0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 10px 30px -15px rgba(0,0,0,0.06);
            overflow:hidden; animation: idxFadeUp 0.5s ease 0.1s both;
        }
        .idx-table-wrap { overflow-x: auto; }
        .idx-table { width:100%; border-collapse:collapse; }
        .idx-table thead { background:#f9fafb; }
        .idx-table thead th {
            padding:0.85rem 1.5rem; text-align:left;
            font-size:0.7rem; font-weight:700; text-transform:uppercase;
            letter-spacing:0.05em; color:#6b7280; border-bottom:1px solid #e5e7eb;
            user-select: none;
        }
        .idx-table thead th.sortable { cursor: pointer; }
        .idx-table thead th.sortable:hover { color: #4f46e5; background: #f3f4f6; }
        .idx-sort-icon { display: inline-block; margin-left: 0.25rem; opacity: 0.4; }
        .idx-sort-icon.active { opacity: 1; color: #4f46e5; }
        .idx-table tbody tr {
            border-bottom:1px solid #f3f4f6;
            transition: background 0.2s ease;
            opacity:0; animation: idxFadeUp 0.45s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .idx-table tbody tr:hover { background:#f9fafb; }
        .idx-table tbody tr.selected { background: #eef2ff; }
        .idx-table tbody tr:hover .idx-actions-cell { opacity: 1; }
        .idx-table tbody td { padding:0.95rem 1.5rem; font-size:0.875rem; color:#374151; }
        .idx-table.dense tbody td { padding: 0.5rem 1rem; font-size: 0.82rem; }
        .idx-checkbox {
            width: 16px; height: 16px; border-radius: 4px; cursor: pointer;
            accent-color: #4f46e5;
        }

        /* ============ Badges ============ */
        .idx-badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.2rem 0.6rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 600;
        }
        .idx-badge-active { background: #ecfdf5; color: #065f46; }
        .idx-badge-inactive { background: #fef2f2; color: #991b1b; }
        .idx-badge-pending { background: #fef3c7; color: #92400e; }

        /* ============ Actions ============ */
        .idx-actions-cell { text-align:right; opacity:0.6; transition:opacity 0.2s ease; }
        .idx-action-btn {
            display:inline-flex; align-items:center; gap:0.35rem;
            padding:0.35rem 0.65rem; border-radius:0.4rem;
            font-size:0.8rem; font-weight:600; text-decoration:none;
            transition:all 0.2s ease; border:none; cursor:pointer; background:transparent;
        }
        .idx-action-edit { color:#4f46e5; }
        .idx-action-edit:hover { background:#eef2ff; color:#3730a3; }
        .idx-action-delete { color:#dc2626; }
        .idx-action-delete:hover { background:#fee2e2; color:#991b1b; }
        .idx-action-inline { display: inline; }

        /* ============ Vue cartes ============ */
        .idx-cards-view {
            display: none;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem; padding: 1.5rem;
        }
        .idx-cards-view.active { display: grid; }
        .idx-cards-view .idx-table-wrap { display: none; }
        .idx-card-item {
            background: #fff; border: 1px solid #e5e7eb; border-radius: 0.7rem;
            padding: 1rem; transition: all 0.25s ease;
            animation: idxFadeUp 0.4s ease both;
        }
        .idx-card-item:hover { transform: translateY(-3px); box-shadow: 0 12px 24px -10px rgba(0,0,0,0.12); border-color: #c7d2fe; }

        /* ============ Empty ============ */
        .idx-empty { padding:3rem 1.5rem; text-align:center; animation: idxFadeUp 0.5s ease both; }
        .idx-empty-icon {
            width:64px; height:64px; margin:0 auto 1rem;
            display:flex; align-items:center; justify-content:center; border-radius:50%;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color:#6366f1;
        }
        .idx-empty h3 { font-size:1.05rem; font-weight:600; color:#111827; margin:0 0 0.4rem; }
        .idx-empty p  { font-size:0.9rem; color:#6b7280; margin:0 0 1.25rem; }

        /* ============ Footer pagination ============ */
        .idx-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 1.5rem; border-top: 1px solid #e5e7eb; flex-wrap: wrap; gap: 1rem;
        }
        .idx-footer-info { font-size: 0.85rem; color: #6b7280; }
        .idx-per-page {
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.85rem; color: #6b7280;
        }
        .idx-per-page select {
            padding: 0.35rem 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.4rem;
            font-size: 0.85rem; background: #fff; cursor: pointer;
        }

        /* ============ Toast ============ */
        .idx-toast-container {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .idx-toast {
            padding: 0.85rem 1.1rem; border-radius: 0.6rem; background: #111827;
            color: #fff; font-size: 0.875rem; font-weight: 500;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.3);
            animation: idxSlideIn 0.4s cubic-bezier(0.16,1,0.3,1);
            display: flex; align-items: center; gap: 0.6rem;
        }
        .idx-toast.success { background: #059669; }
        .idx-toast.error   { background: #dc2626; }
        .idx-toast.info    { background: #2563eb; }

        /* ============ Scroll top ============ */
        .idx-scroll-top {
            position: fixed; bottom: 24px; right: 24px; z-index: 50;
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff; border: none; cursor: pointer;
            display: none; align-items: center; justify-content: center;
            box-shadow: 0 6px 20px rgba(79,70,229,0.4);
            transition: all 0.3s ease;
        }
        .idx-scroll-top.visible { display: flex; }
        .idx-scroll-top:hover { transform: translateY(-3px) scale(1.05); }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-2 px-4 sm:px-6 lg:px-8">

            {{-- Flash --}}
            @if (session('status'))
                <div class="idx-flash success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="idx-flash error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- KPI --}}
            @php
                $todayCount = $rows->where('created_at', '>=', now()->startOfDay())->count() ?? 0;
            @endphp
            <div class="idx-kpis">
                <div class="idx-kpi">
                    <div class="idx-kpi-icon" style="background:#eef2ff;color:#4f46e5;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="idx-kpi-value">{{ $rows->total() }}</p>
                        <p class="idx-kpi-label">Total</p>
                    </div>
                </div>
                <div class="idx-kpi">
                    <div class="idx-kpi-icon" style="background:#ecfdf5;color:#10b981;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="idx-kpi-value">{{ $todayCount }}</p>
                        <p class="idx-kpi-label">Ajoutés aujourd'hui</p>
                    </div>
                </div>
                <div class="idx-kpi">
                    <div class="idx-kpi-icon" style="background:#fef3c7;color:#f59e0b;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="idx-kpi-value">{{ $rows->total() }}</p>
                        <p class="idx-kpi-label">Actifs</p>
                    </div>
                </div>
                <div class="idx-kpi">
                    <div class="idx-kpi-icon" style="background:#fef2f2;color:#ef4444;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="idx-kpi-value">{{ $rows->total() - $todayCount }}</p>
                        <p class="idx-kpi-label">Anciens</p>
                    </div>
                </div>
            </div>

            {{-- Toolbar --}}
            <div class="idx-toolbar">
                <div class="idx-search">
                    <svg class="idx-search-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="idx-search" placeholder="Rechercher dans la liste…" autocomplete="off">
                    <span class="idx-search-kbd">/</span>
                    <div class="idx-search-spinner" id="idx-search-spinner"></div>
                    <button type="button" id="idx-search-clear" class="idx-search-clear" title="Effacer">×</button>
                </div>

                <select class="idx-filter-select" id="idx-filter-status">
                    <option value="">Tous les statuts</option>
                    <option value="active">Actifs</option>
                    <option value="inactive">Inactifs</option>
                </select>

                <div class="idx-view-toggle">
                    <button class="idx-view-btn active" data-view="table" title="Vue tableau">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                    </button>
                    <button class="idx-view-btn" data-view="cards" title="Vue cartes">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Barre de sélection multiple --}}
            <div class="idx-bulk-bar" id="idx-bulk-bar">
                <span class="idx-bulk-count"><span id="idx-bulk-n">0</span> sélectionné(s)</span>
                <button class="idx-bulk-btn idx-bulk-danger" id="idx-bulk-delete">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Supprimer
                </button>
                <button class="idx-bulk-btn idx-bulk-neutral" id="idx-bulk-clear">Annuler</button>
            </div>

            {{-- Carte tableau --}}
            <div class="idx-card" id="idx-card">
                <div class="idx-table-wrap" id="idx-table-wrap">
                    <table class="idx-table" id="idx-table">
                        <thead>
                            <tr>
                                <th style="width: 40px; padding-left: 1.5rem;">
                                    <input type="checkbox" class="idx-checkbox" id="idx-check-all">
                                </th>
                                @foreach ($columns as $key => $label)
                                    <th class="sortable" data-sort="{{ $key }}">
                                        {{ $label }}
                                        <span class="idx-sort-icon">↕</span>
                                    </th>
                                @endforeach
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="idx-tbody">
                            @forelse ($rows as $i => $row)
                                <tr class="idx-row" data-status="active" data-row='@json($row)' style="animation-delay: {{ min(0.6, 0.03 * $i) }}s">
                                    <td style="padding-left: 1.5rem;">
                                        <input type="checkbox" class="idx-checkbox idx-row-check" data-id="{{ $i }}">
                                    </td>
                                    @foreach ($columns as $key => $label)
                                        <td data-col="{{ $key }}">{{ $row[$key] }}</td>
                                    @endforeach
                                    <td class="idx-actions-cell">
                                        <a href="{{ $row['edit_url'] }}" class="idx-action-btn idx-action-edit">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Modifier
                                        </a>
                                        <form method="POST" action="{{ $row['delete_url'] }}" class="idx-action-inline"
                                              onsubmit="return confirm('Confirmer la suppression ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="idx-action-btn idx-action-delete">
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
                                    <td colspan="{{ count($columns) + 2 }}">
                                        <div class="idx-empty">
                                            <div class="idx-empty-icon">
                                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                          d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                                </svg>
                                            </div>
                                            <h3>Aucun élément pour le moment</h3>
                                            <p>Commencez par créer votre premier élément.</p>
                                            <a href="{{ route($createRoute) }}" class="idx-btn-primary" style="display:inline-flex;">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Créer maintenant
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Vue cartes (générée par JS) --}}
                <div class="idx-cards-view" id="idx-cards-view"></div>

                <div id="idx-no-results" style="display:none; padding:2rem 1.5rem; text-align:center; color:#6b7280; font-size:0.9rem;">
                    Aucun résultat pour cette recherche.
                </div>

                @if ($rows->hasPages())
                    <div class="idx-footer">
                        <div class="idx-footer-info">
                            Affichage de <strong>{{ $rows->firstItem() }}</strong> à <strong>{{ $rows->lastItem() }}</strong> sur <strong>{{ $rows->total() }}</strong>
                        </div>
                        <div class="idx-per-page">
                            <label for="idx-per-page">Par page :</label>
                            <select id="idx-per-page" onchange="window.location.href='{{ $rows->url(1) }}&per_page=' + this.value">
                                <option value="10" @selected(request('per_page') == 10)>10</option>
                                <option value="15" @selected(request('per_page', 15) == 15)>15</option>
                                <option value="25" @selected(request('per_page') == 25)>25</option>
                                <option value="50" @selected(request('per_page') == 50)>50</option>
                                <option value="100" @selected(request('per_page') == 100)>100</option>
                            </select>
                        </div>
                    </div>
                    <div style="padding: 0 1.5rem 1rem;">{{ $rows->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Toast container --}}
    <div class="idx-toast-container" id="idx-toast-container"></div>

    {{-- Scroll top --}}
    <button class="idx-scroll-top" id="idx-scroll-top" title="Retour en haut">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

    <script>
        (function () {
            'use strict';
            function ready(fn) { document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn); }

            ready(function () {
                // ============ Toast ============
                function toast(msg, type) {
                    type = type || 'info';
                    var c = document.getElementById('idx-toast-container');
                    if (!c) return;
                    var t = document.createElement('div');
                    t.className = 'idx-toast ' + type;
                    t.textContent = msg;
                    c.appendChild(t);
                    setTimeout(function () {
                        t.style.opacity = '0';
                        t.style.transition = 'opacity 0.3s';
                        setTimeout(function () { t.remove(); }, 300);
                    }, 3000);
                }

                // ============ Recherche ============
                var input = document.getElementById('idx-search');
                var clear = document.getElementById('idx-search-clear');
                var spinner = document.getElementById('idx-search-spinner');
                var rows  = Array.from(document.querySelectorAll('.idx-row'));
                var noRes = document.getElementById('idx-no-results');
                var filterStatus = document.getElementById('idx-filter-status');

                function applyFilter() {
                    var q = (input.value || '').trim().toLowerCase();
                    var status = filterStatus.value;
                    var visible = 0;

                    rows.forEach(function (tr) {
                        var textMatch = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
                        var statusMatch = !status || tr.dataset.status === status;
                        var match = textMatch && statusMatch;
                        tr.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });

                    if (noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
                    clear.classList.toggle('visible', q.length > 0);
                    var info = document.getElementById('idx-filtered-info');
                    var infoCount = document.getElementById('idx-filtered-count');
                    if (info && infoCount) {
                        if (q || status) {
                            info.style.display = 'inline';
                            infoCount.textContent = visible;
                        } else {
                            info.style.display = 'none';
                        }
                    }
                }

                if (input) {
                    var timer;
                    input.addEventListener('input', function () {
                        spinner.classList.add('visible');
                        clearTimeout(timer);
                        timer = setTimeout(function () {
                            applyFilter();
                            spinner.classList.remove('visible');
                        }, 250);
                    });
                }
                if (clear) {
                    clear.addEventListener('click', function () {
                        input.value = '';
                        applyFilter();
                        input.focus();
                    });
                }
                if (filterStatus) filterStatus.addEventListener('change', applyFilter);

                // ============ Tri des colonnes ============
                var sortState = { col: null, dir: 1 };
                document.querySelectorAll('.idx-table th.sortable').forEach(function (th) {
                    th.addEventListener('click', function () {
                        var col = th.dataset.sort;
                        if (sortState.col === col) sortState.dir *= -1;
                        else { sortState.col = col; sortState.dir = 1; }

                        document.querySelectorAll('.idx-sort-icon').forEach(function (i) {
                            i.classList.remove('active');
                            i.textContent = '↕';
                        });
                        var icon = th.querySelector('.idx-sort-icon');
                        icon.classList.add('active');
                        icon.textContent = sortState.dir === 1 ? '↑' : '↓';

                        var tbody = document.getElementById('idx-tbody');
                        var rowsArr = Array.from(tbody.querySelectorAll('.idx-row'));
                        rowsArr.sort(function (a, b) {
                            var av = a.querySelector('[data-col="' + col + '"]').textContent.trim();
                            var bv = b.querySelector('[data-col="' + col + '"]').textContent.trim();
                            return av.localeCompare(bv, 'fr', { numeric: true }) * sortState.dir;
                        });
                        rowsArr.forEach(function (r) { tbody.appendChild(r); });
                    });
                });

                // ============ Sélection multiple ============
                var checkAll = document.getElementById('idx-check-all');
                var bulkBar = document.getElementById('idx-bulk-bar');
                var bulkN = document.getElementById('idx-bulk-n');

                function updateBulk() {
                    var checks = document.querySelectorAll('.idx-row-check:checked');
                    if (bulkBar) bulkBar.classList.toggle('visible', checks.length > 0);
                    if (bulkN) bulkN.textContent = checks.length;
                    document.querySelectorAll('.idx-row-check').forEach(function (c) {
                        c.closest('tr').classList.toggle('selected', c.checked);
                    });
                }

                document.addEventListener('change', function (e) {
                    if (e.target.matches('.idx-row-check')) updateBulk();
                });
                if (checkAll) {
                    checkAll.addEventListener('change', function () {
                        document.querySelectorAll('.idx-row-check').forEach(function (c) {
                            c.checked = checkAll.checked;
                        });
                        updateBulk();
                    });
                }

                var bulkClear = document.getElementById('idx-bulk-clear');
                if (bulkClear) bulkClear.addEventListener('click', function () {
                    document.querySelectorAll('.idx-row-check').forEach(function (c) { c.checked = false; });
                    if (checkAll) checkAll.checked = false;
                    updateBulk();
                });

                var bulkDel = document.getElementById('idx-bulk-delete');
                if (bulkDel) bulkDel.addEventListener('click', function () {
                    var n = document.querySelectorAll('.idx-row-check:checked').length;
                    if (n === 0) return;
                    if (!confirm('Supprimer ' + n + ' élément(s) ? Cette action est irréversible.')) return;
                    toast(n + ' élément(s) supprimé(s) (simulation)', 'success');
                    document.querySelectorAll('.idx-row-check:checked').forEach(function (c) {
                        var tr = c.closest('tr');
                        tr.style.transition = 'opacity 0.3s, transform 0.3s';
                        tr.style.opacity = '0';
                        tr.style.transform = 'translateX(-20px)';
                        setTimeout(function () { tr.remove(); }, 300);
                    });
                    setTimeout(updateBulk, 350);
                });

                // ============ Vue cartes / tableau ============
                var viewBtns = document.querySelectorAll('.idx-view-btn');
                var cardsView = document.getElementById('idx-cards-view');
                var tableWrap = document.getElementById('idx-table-wrap');

                function buildCards() {
                    if (!cardsView) return;
                    cardsView.innerHTML = '';
                    document.querySelectorAll('.idx-row').forEach(function (tr) {
                        if (tr.style.display === 'none') return;
                        var card = document.createElement('div');
                        card.className = 'idx-card-item';
                        var html = '';
                        tr.querySelectorAll('td[data-col]').forEach(function (td) {
                            html += '<div style="margin-bottom:0.4rem;font-size:0.85rem;color:#374151;">' + td.textContent + '</div>';
                        });
                        card.innerHTML = html;
                        var actions = tr.querySelector('.idx-actions-cell');
                        if (actions) {
                            var clone = actions.cloneNode(true);
                            clone.style.opacity = '1';
                            clone.style.marginTop = '0.5rem';
                            card.appendChild(clone);
                        }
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

                // ============ Export CSV ============
                var exportBtn = document.getElementById('idx-export');
                if (exportBtn) exportBtn.addEventListener('click', function () {
                    var headers = [];
                    document.querySelectorAll('.idx-table thead th[data-sort]').forEach(function (th) {
                        headers.push(th.textContent.replace('↕','').replace('↑','').replace('↓','').trim());
                    });
                    var csv = [headers.join(';')];
                    document.querySelectorAll('.idx-row').forEach(function (tr) {
                        if (tr.style.display === 'none') return;
                        var line = [];
                        tr.querySelectorAll('td[data-col]').forEach(function (td) {
                            line.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
                        });
                        csv.push(line.join(';'));
                    });
                    var blob = new Blob(['\ufeff' + csv.join('\n')], { type: 'text/csv;charset=utf-8' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url; a.download = '{{ Str::slug($title) }}-' + new Date().toISOString().slice(0,10) + '.csv';
                    a.click();
                    URL.revokeObjectURL(url);
                    toast('Export CSV généré', 'success');
                });

                // ============ Raccourcis clavier ============
                document.addEventListener('keydown', function (e) {
                    if (e.target.matches('input, textarea, select')) {
                        if (e.key === 'Escape' && e.target === input) {
                            input.value = ''; applyFilter(); input.blur();
                        }
                        return;
                    }
                    if (e.key === '/') { e.preventDefault(); input && input.focus(); }
                    if (e.key === 'n') { e.preventDefault(); window.location.href = '{{ route($createRoute) }}'; }
                    if (e.key === 'Escape') {
                        document.querySelectorAll('.idx-row-check').forEach(function (c) { c.checked = false; });
                        if (checkAll) checkAll.checked = false;
                        updateBulk();
                    }
                });

                // ============ Scroll top ============
                var scrollBtn = document.getElementById('idx-scroll-top');
                window.addEventListener('scroll', function () {
                    if (scrollBtn) scrollBtn.classList.toggle('visible', window.scrollY > 400);
                });
                if (scrollBtn) scrollBtn.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });
        })();
    </script>
</x-app-layout>