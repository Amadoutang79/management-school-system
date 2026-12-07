<x-app-layout>
    <x-slot name="header">
        <div class="adm-header">
            <div class="adm-header-title">
                <div class="adm-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="adm-title">Admissions et inscriptions</h2>
                    <p class="adm-subtitle">Gérez les demandes d'admission des nouveaux élèves</p>
                </div>
            </div>
            <a href="{{ route('admissions.create') }}" class="adm-btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle demande
            </a>
        </div>
    </x-slot>

    @php
        // Calcul des KPIs pour la page actuelle
        $total = $applications->count();
        $pending = $applications->where('status', 'pending')->count();
        $approved = $applications->where('status', 'approved')->count();
        $rejected = $applications->where('status', 'rejected')->count();
    @endphp

    <style>
        @keyframes admFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Header */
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
        .adm-kpi:nth-child(4) { animation-delay: 0.2s; }
        
        .adm-kpi-icon { width: 42px; height: 42px; border-radius: 0.6rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .adm-kpi-label { font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.2rem; }
        .adm-kpi-value { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; line-height: 1; }

        /* Barre d'outils */
        .adm-toolbar {
            display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;
            background: #fff; padding: 1rem; border-radius: 0.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            animation: admFadeUp 0.4s ease 0.25s both;
        }
        .adm-search { flex: 1; min-width: 250px; position: relative; }
        .adm-search input {
            width: 100%; padding: 0.65rem 1rem 0.65rem 2.5rem; border: 1px solid #d1d5db;
            border-radius: 0.5rem; font-size: 0.875rem; color: #111827; transition: all 0.2s;
        }
        .adm-search input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .adm-search svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); color: #9ca3af; }
        
        .adm-select {
            padding: 0.65rem 2rem 0.65rem 1rem; border: 1px solid #d1d5db; border-radius: 0.5rem;
            font-size: 0.875rem; color: #111827; background-color: #fff; cursor: pointer;
            appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 0.5rem center; background-size: 16px;
        }
        .adm-select:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }

        /* Tableau */
        .adm-card {
            background: #fff; border-radius: 0.75rem; overflow: hidden;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            animation: admFadeUp 0.5s ease 0.3s both;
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

        /* Badges de statut */
        .adm-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 600;
        }
        .adm-badge-pending { background: #fef3c7; color: #92400e; }
        .adm-badge-approved { background: #d1fae5; color: #065f46; }
        .adm-badge-rejected { background: #fee2e2; color: #991b1b; }
        .adm-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
        .adm-badge-pending .adm-badge-dot { background: #f59e0b; animation: admPulse 1.5s infinite; }
        .adm-badge-approved .adm-badge-dot { background: #10b981; }
        .adm-badge-rejected .adm-badge-dot { background: #ef4444; }
        @keyframes admPulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }

        /* Actions */
        .adm-actions { display: flex; justify-content: flex-end; gap: 0.5rem; }
        .adm-btn-action {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.4rem 0.75rem; border-radius: 0.4rem; font-size: 0.8rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s; border: none; cursor: pointer;
        }
        .adm-btn-accept { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .adm-btn-accept:hover { background: #d1fae5; transform: translateY(-1px); }
        .adm-btn-reject { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .adm-btn-reject:hover { background: #fee2e2; transform: translateY(-1px); }

        /* État vide */
        .adm-empty { padding: 4rem 2rem; text-align: center; }
        .adm-empty svg { color: #cbd5e1; margin-bottom: 1rem; }
        .adm-empty h3 { font-size: 1.1rem; font-weight: 600; color: #374151; margin: 0 0 0.5rem; }
        .adm-empty p { color: #6b7280; margin-bottom: 1.5rem; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            
            {{-- Alertes --}}
            @if (session('status'))
                <div style="background: #ecfdf5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #10b981; display: flex; align-items: center; gap: 0.5rem; animation: admFadeUp 0.4s ease both;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('status') }}
                </div>
            @endif
            @error('admission')
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #ef4444; animation: admFadeUp 0.4s ease both;">
                    {{ $message }}
                </div>
            @enderror

            {{-- KPIs --}}
            <div class="adm-kpis">
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #eff6ff; color: #3b82f6;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">Total</p>
                        <p class="adm-kpi-value">{{ $total }}</p>
                    </div>
                </div>
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #fef3c7; color: #f59e0b;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">En attente</p>
                        <p class="adm-kpi-value">{{ $pending }}</p>
                    </div>
                </div>
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #ecfdf5; color: #10b981;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">Acceptées</p>
                        <p class="adm-kpi-value">{{ $approved }}</p>
                    </div>
                </div>
                <div class="adm-kpi">
                    <div class="adm-kpi-icon" style="background: #fef2f2; color: #ef4444;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="adm-kpi-label">Refusées</p>
                        <p class="adm-kpi-value">{{ $rejected }}</p>
                    </div>
                </div>
            </div>

            {{-- Barre de recherche et filtre --}}
            <div class="adm-toolbar">
                <div class="adm-search">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="searchInput" placeholder="Rechercher un élève, un parent, un matricule...">
                </div>
                <select id="statusFilter" class="adm-select">
                    <option value="">Tous les statuts</option>
                    <option value="pending">En attente</option>
                    <option value="approved">Acceptées</option>
                    <option value="rejected">Refusées</option>
                </select>
            </div>

            {{-- Tableau --}}
            <div class="adm-card">
                <div class="adm-table-wrap">
                    <table class="adm-table" id="admissionsTable">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Parent / Tuteur</th>
                                <th>Téléphone</th>
                                <th>Classe demandée</th>
                                <th>Statut</th>
                                <th>Matricule</th>
                                <th style="text-align: right;">Décision</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $i => $application)
                                <tr class="adm-row" data-status="{{ $application->status }}" style="animation-delay: {{ min(0.5, $i * 0.05) }}s;">
                                    <td>
                                        <div style="font-weight: 600; color: #111827;">{{ $application->student_name }}</div>
                                    </td>
                                    <td>{{ $application->guardian_name }}</td>
                                    <td>{{ $application->guardian_phone }}</td>
                                    <td>
                                        <span style="background: #f1f5f9; padding: 0.2rem 0.6rem; border-radius: 0.3rem; font-size: 0.8rem; font-weight: 500;">
                                            {{ $application->classroom?->name ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($application->status === 'pending')
                                            <span class="adm-badge adm-badge-pending"><span class="adm-badge-dot"></span> En attente</span>
                                        @elseif($application->status === 'approved')
                                            <span class="adm-badge adm-badge-approved"><span class="adm-badge-dot"></span> Acceptée</span>
                                        @else
                                            <span class="adm-badge adm-badge-rejected"><span class="adm-badge-dot"></span> Refusée</span>
                                        @endif
                                    </td>
                                    <td style="color: #6b7280; font-family: monospace;">{{ $application->student?->registration_number ?? '—' }}</td>
                                    <td>
                                        @if ($application->status === 'pending')
                                            <div class="adm-actions">
                                                <form method="POST" action="{{ route('admissions.approve', $application) }}" onsubmit="return confirm('Accepter cette admission et inscrire l’élève ?')">
                                                    @csrf
                                                    <button type="submit" class="adm-btn-action adm-btn-accept">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        Accepter
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admissions.reject', $application) }}" onsubmit="return confirm('Refuser cette demande ?')">
                                                    @csrf
                                                    <button type="submit" class="adm-btn-action adm-btn-reject">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        Refuser
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span style="color: #9ca3af; font-size: 0.8rem; font-style: italic;">Traitée</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="adm-empty">
                                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                            <h3>Aucune demande d'admission</h3>
                                            <p>Commencez par créer votre première demande.</p>
                                            <a href="{{ route('admissions.create') }}" class="adm-btn-primary" style="display: inline-flex;">Nouvelle demande</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div id="noResults" style="display: none; padding: 2rem; text-align: center; color: #6b7280; font-size: 0.9rem;">
                    Aucun résultat pour votre recherche.
                </div>
                @if ($applications->hasPages())
                    <div style="padding: 1rem 1.5rem; border-top: 1px solid #e5e7eb;">{{ $applications->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const rows = document.querySelectorAll('.adm-row');
            const noResults = document.getElementById('noResults');

            function filterTable() {
                const query = searchInput.value.toLowerCase().trim();
                const status = statusFilter.value;
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const rowStatus = row.getAttribute('data-status');
                    
                    const matchesQuery = text.includes(query);
                    const matchesStatus = !status || rowStatus === status;

                    if (matchesQuery && matchesStatus) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                noResults.style.display = (visibleCount === 0 && rows.length > 0) ? 'block' : 'none';
            }

            searchInput.addEventListener('input', filterTable);
            statusFilter.addEventListener('change', filterTable);
        });
    </script>
</x-app-layout>