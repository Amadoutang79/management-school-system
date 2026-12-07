<x-app-layout>
    <x-slot name="header">
        <div class="his-header">
            <div class="his-header-title">
                <div class="his-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="his-title">Présences et absences</h2>
                    <p class="his-subtitle">Consultez l'historique des appels par date et par classe</p>
                </div>
            </div>
            <a href="{{ route('attendances.create', ['date' => $date, 'classroom_id' => $classroomId]) }}" class="his-btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Faire l'appel
            </a>
        </div>
    </x-slot>

    <style>
        @keyframes hisFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .his-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .his-header-title { display: flex; align-items: center; gap: 1rem; }
        .his-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #fdf2f8, #fce7f3); color: #db2777;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(219,39,119,0.15);
        }
        .his-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .his-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .his-btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: linear-gradient(135deg, #db2777, #be185d); color: #fff;
            padding: 0.65rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            text-decoration: none; border: none; cursor: pointer;
            box-shadow: 0 4px 12px rgba(219,39,119,0.3); transition: all 0.2s ease;
        }
        .his-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(219,39,119,0.4); }

        /* Barre de filtres */
        .his-filter-bar {
            display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem;
            background: #fff; padding: 1.25rem; border-radius: 0.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem; animation: hisFadeUp 0.4s ease both;
        }
        .his-field { display: flex; flex-direction: column; gap: 0.35rem; }
        .his-field label { font-size: 0.8rem; font-weight: 600; color: #4b5563; }
        .his-input {
            padding: 0.65rem 0.85rem; border: 1px solid #d1d5db; border-radius: 0.5rem;
            font-size: 0.875rem; color: #111827; transition: all 0.2s;
        }
        .his-input:focus { outline: none; border-color: #db2777; box-shadow: 0 0 0 3px rgba(219,39,119,0.15); }
        
        .his-btn-filter {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #1f2937; color: #fff; padding: 0.65rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s;
        }
        .his-btn-filter:hover { background: #111827; transform: translateY(-1px); }

        /* KPI Cards */
        .his-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .his-kpi {
            background: #fff; border-radius: 0.75rem; padding: 1.25rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 1rem;
            animation: hisFadeUp 0.4s ease both;
        }
        .his-kpi:nth-child(1) { animation-delay: 0.05s; }
        .his-kpi:nth-child(2) { animation-delay: 0.1s; }
        .his-kpi:nth-child(3) { animation-delay: 0.15s; }
        .his-kpi:nth-child(4) { animation-delay: 0.2s; }
        
        .his-kpi-icon { width: 44px; height: 44px; border-radius: 0.6rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .his-kpi-label { font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.2rem; }
        .his-kpi-value { font-size: 1.6rem; font-weight: 800; color: #111827; margin: 0; line-height: 1; }

        /* Tableau */
        .his-card {
            background: #fff; border-radius: 0.75rem; overflow: hidden;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            animation: hisFadeUp 0.5s ease 0.25s both;
        }
        .his-table-wrap { overflow-x: auto; max-height: 65vh; }
        .his-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        .his-table thead th {
            position: sticky; top: 0; z-index: 10; background: #f8fafc;
            padding: 0.85rem 1.5rem; text-align: left;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            color: #64748b; letter-spacing: 0.05em; border-bottom: 1px solid #e2e8f0;
        }
        
        .his-table tbody tr {
            border-bottom: 1px solid #f1f5f9; transition: all 0.2s;
            opacity: 0; animation: hisFadeUp 0.4s ease forwards;
        }
        .his-table tbody tr:hover { background: #f8fafc; }
        .his-table tbody td { padding: 0.85rem 1.5rem; font-size: 0.875rem; color: #334155; vertical-align: middle; }

        /* Badges de Statut */
        .his-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 600;
        }
        .his-badge-present { background: #d1fae5; color: #065f46; }
        .his-badge-absent { background: #fee2e2; color: #991b1b; }
        .his-badge-late { background: #fef3c7; color: #92400e; }
        .his-badge-excused { background: #dbeafe; color: #1e40af; }
        .his-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
        .his-badge-present .his-badge-dot { background: #10b981; }
        .his-badge-absent .his-badge-dot { background: #ef4444; }
        .his-badge-late .his-badge-dot { background: #f59e0b; }
        .his-badge-excused .his-badge-dot { background: #3b82f6; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            
            @if (session('status'))
                <div style="background: #ecfdf5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #10b981; display: flex; align-items: center; gap: 0.5rem; animation: hisFadeUp 0.4s ease both;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Formulaire de filtre --}}
            <form method="GET" action="{{ route('attendances.index') }}" class="his-filter-bar">
                <div class="his-field">
                    <label for="date">Date</label>
                    <input id="date" name="date" type="date" value="{{ $date }}" class="his-input">
                </div>
                <div class="his-field">
                    <label for="classroom_id">Classe</label>
                    <select id="classroom_id" name="classroom_id" class="his-input" style="min-width: 200px;">
                        <option value="">Toutes les classes</option>
                        @foreach ($classrooms as $id => $name)
                            <option value="{{ $id }}" @selected((string) $classroomId === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="his-btn-filter">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filtrer
                </button>
            </form>

            {{-- KPIs --}}
            <div class="his-kpis">
                @php
                    // Configuration des couleurs pour chaque statut
                    $statusConfig = [
                        'present' => ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => '#ecfdf5', 'color' => '#10b981'],
                        'absent' => ['icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => '#fef2f2', 'color' => '#ef4444'],
                        'late' => ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => '#fffbeb', 'color' => '#f59e0b'],
                        'excused' => ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'bg' => '#eff6ff', 'color' => '#3b82f6'],
                    ];
                @endphp

                @foreach ($statuses as $key => $label)
                    <div class="his-kpi">
                        <div class="his-kpi-icon" style="background: {{ $statusConfig[$key]['bg'] ?? '#f3f4f6' }}; color: {{ $statusConfig[$key]['color'] ?? '#6b7280' }};">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $statusConfig[$key]['icon'] ?? 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }}"/></svg>
                        </div>
                        <div>
                            <p class="his-kpi-label">{{ $label }}</p>
                            <p class="his-kpi-value">{{ $summary[$key] ?? 0 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tableau Historique --}}
            <div class="his-card">
                <div class="his-table-wrap">
                    <table class="his-table">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Classe</th>
                                <th>Statut</th>
                                <th>Justification</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $i => $record)
                                <tr style="animation-delay: {{ min(0.5, $i * 0.03) }}s;">
                                    <td>
                                        <div style="font-weight: 600; color: #111827;">{{ $record->student->name }}</div>
                                        <div style="font-size: 0.75rem; color: #6b7280;">{{ $record->student->registration_number ?? '' }}</div>
                                    </td>
                                    <td>
                                        <span style="background: #f1f5f9; padding: 0.2rem 0.6rem; border-radius: 0.3rem; font-size: 0.8rem; font-weight: 500;">
                                            {{ $record->student->classroom?->name ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($record->status === 'present')
                                            <span class="his-badge his-badge-present"><span class="his-badge-dot"></span> Présent</span>
                                        @elseif($record->status === 'absent')
                                            <span class="his-badge his-badge-absent"><span class="his-badge-dot"></span> Absent</span>
                                        @elseif($record->status === 'late')
                                            <span class="his-badge his-badge-late"><span class="his-badge-dot"></span> Retard</span>
                                        @else
                                            <span class="his-badge his-badge-excused"><span class="his-badge-dot"></span> Excusé</span>
                                        @endif
                                    </td>
                                    <td style="color: #6b7280;">{{ $record->justification ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div style="padding: 4rem 2rem; text-align: center;">
                                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; color: #cbd5e1;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin: 0 0 0.5rem;">Aucun appel enregistré</h3>
                                            <p style="color: #6b7280;">Aucune donnée de présence pour cette date et cette classe.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($records->hasPages())
                    <div style="padding: 1rem 1.5rem; border-top: 1px solid #e5e7eb;">{{ $records->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>