<x-app-layout>
    <x-slot name="header">
        <div class="gb-header">
            <div class="gb-header-title">
                <div class="gb-icon-badge">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="gb-title">Bulletins et classement</h2>
                    <p class="gb-subtitle">Consultez les moyennes et le classement par classe</p>
                </div>
            </div>
            @if ($classroomId)
                <button type="button" onclick="window.print()" class="gb-btn-print">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Imprimer / PDF
                </button>
            @endif
        </div>
    </x-slot>

    <style>
        /* Animations & Reset */
        @keyframes gbFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes gbSpin { to { transform: rotate(360deg); } }

        .gb-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .gb-header-title { display: flex; align-items: center; gap: 1rem; }
        .gb-icon-badge {
            width: 48px; height: 48px; border-radius: 0.75rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
        }
        .gb-title { font-size: 1.5rem; font-weight: 700; color: #111827; margin: 0; }
        .gb-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .gb-btn-print {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #fff; color: #374151; border: 1px solid #e5e7eb;
            padding: 0.6rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s ease; box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .gb-btn-print:hover { background: #f9fafb; border-color: #d1d5db; transform: translateY(-1px); box-shadow: 0 4px 6px rgba(0,0,0,0.05); }

        /* Filtres */
        .gb-filters {
            display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem;
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);
            padding: 1.25rem; border-radius: 0.75rem; border: 1px solid #f3f4f6;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            position: sticky; top: 1rem; z-index: 40;
            animation: gbFadeUp 0.4s ease both;
        }
        .gb-field { display: flex; flex-direction: column; gap: 0.35rem; }
        .gb-field label { font-size: 0.8rem; font-weight: 600; color: #4b5563; }
        .gb-input {
            padding: 0.6rem 0.8rem; border: 1px solid #d1d5db; border-radius: 0.5rem;
            font-size: 0.875rem; color: #111827; transition: all 0.2s;
        }
        .gb-input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        
        .gb-btn-submit {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.6rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .gb-btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 15px rgba(79,70,229,0.4); }
        .gb-btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }

        /* Tableau */
        .gb-card {
            background: #fff; border-radius: 0.75rem; overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.01);
            border: 1px solid #e5e7eb;
            animation: gbFadeUp 0.5s ease 0.1s both;
        }
        .gb-card-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #e5e7eb; background: #f9fafb; display: flex; justify-content: space-between; align-items: center; }
        .gb-card-title { font-size: 1.1rem; font-weight: 700; color: #111827; margin: 0; }
        .gb-card-meta { font-size: 0.8rem; color: #6b7280; background: #fff; padding: 0.25rem 0.75rem; border-radius: 999px; border: 1px solid #e5e7eb; }
        
        .gb-table-wrapper { overflow-x: auto; max-height: 70vh; }
        .gb-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        .gb-table thead th {
            position: sticky; top: 0; z-index: 10;
            background: #f8fafc; padding: 0.85rem 1rem;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            color: #64748b; letter-spacing: 0.05em;
            border-bottom: 2px solid #e2e8f0; text-align: left;
        }
        .gb-table thead th.center { text-align: center; }
        .gb-table thead th.right { text-align: right; }

        .gb-table tbody tr {
            transition: all 0.2s ease; border-bottom: 1px solid #f1f5f9;
            opacity: 0; animation: gbFadeUp 0.4s ease forwards;
        }
        .gb-table tbody tr:hover { background: #f8fafc; transform: scale(1.002); box-shadow: 0 4px 6px -4px rgba(0,0,0,0.05); }
        
        .gb-table td { padding: 0.85rem 1rem; font-size: 0.875rem; color: #334155; vertical-align: middle; }
        
        /* Sticky first columns */
        .gb-sticky-col-1 { position: sticky; left: 0; background: inherit; z-index: 5; border-right: 1px solid #f1f5f9; }
        .gb-sticky-col-2 { position: sticky; left: 60px; background: inherit; z-index: 5; border-right: 1px solid #f1f5f9; }
        
        /* Podium / Rang */
        .gb-rank {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 50%;
            font-weight: 700; font-size: 0.85rem;
        }
        .gb-rank-1 { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #fff; box-shadow: 0 2px 5px rgba(245,158,11,0.4); }
        .gb-rank-2 { background: linear-gradient(135deg, #cbd5e1, #94a3b8); color: #fff; box-shadow: 0 2px 5px rgba(148,163,184,0.4); }
        .gb-rank-3 { background: linear-gradient(135deg, #fcd34d, #b45309); color: #fff; box-shadow: 0 2px 5px rgba(180,83,9,0.4); }
        .gb-rank-default { background: #f1f5f9; color: #64748b; }

        /* Note badges */
        .gb-grade { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 6px; font-weight: 600; font-size: 0.8rem; }
        .gb-grade-good { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .gb-grade-avg { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .gb-grade-bad { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .gb-grade-empty { color: #94a3b8; }

        /* Print */
        @media print {
            .no-print, .gb-filters, .gb-btn-print { display: none !important; }
            body { background: #fff !important; }
            .gb-card { box-shadow: none !important; border: 1px solid #000 !important; }
            .gb-table-wrapper { max-height: none !important; overflow: visible !important; }
            .gb-table thead th { position: static !important; background: #eee !important; color: #000 !important; }
            .gb-rank, .gb-grade { border: 1px solid #000 !important; background: transparent !important; color: #000 !important; box-shadow: none !important; }
            .py-8 { padding: 0 !important; }
        }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            
            {{-- Formulaire de filtres --}}
            <form method="GET" action="{{ route('reports.gradebook') }}" class="gb-filters no-print" id="gb-filter-form">
                <div class="gb-field">
                    <label for="classroom_id">Classe</label>
                    <select id="classroom_id" name="classroom_id" required class="gb-input" style="min-width: 200px;">
                        <option value="">— Sélectionner une classe —</option>
                        @foreach ($classrooms as $id => $name)
                            <option value="{{ $id }}" @selected((string) $classroomId === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="gb-field">
                    <label for="start_date">Du</label>
                    <input id="start_date" name="start_date" type="date" value="{{ $startDate }}" class="gb-input">
                </div>
                <div class="gb-field">
                    <label for="end_date">Au</label>
                    <input id="end_date" name="end_date" type="date" value="{{ $endDate }}" class="gb-input">
                </div>
                <button type="submit" class="gb-btn-submit" id="gb-btn-submit">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="gb-btn-text">Afficher</span>
                    <span class="gb-spinner" style="display:none; width:14px; height:14px; border:2px solid rgba(255,255,255,0.4); border-top-color:#fff; border-radius:50%; animation: gbSpin 0.6s linear infinite;"></span>
                </button>
            </form>

            {{-- Résultats --}}
            @if ($classroomId)
                <div class="gb-card">
                    <div class="gb-card-header">
                        <h3 class="gb-card-title">{{ $classrooms[$classroomId] ?? 'Classe' }}</h3>
                        <span class="gb-card-meta">
                            Du {{ $startDate ? \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') : 'Début' }}
                            au {{ $endDate ? \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') : 'Aujourd’hui' }}
                        </span>
                    </div>
                    <div class="gb-table-wrapper">
                        <table class="gb-table">
                            <thead>
                                <tr>
                                    <th class="center gb-sticky-col-1" style="width: 60px;">Rang</th>
                                    <th class="gb-sticky-col-2" style="min-width: 200px;">Élève</th>
                                    @foreach ($subjects as $subject)
                                        <th class="center">
                                            {{ $subject['name'] }}<br>
                                            <span style="font-size: 0.65rem; font-weight: 500; text-transform: none; color: #94a3b8;">Coef. {{ number_format($subject['coefficient'], 2) }}</span>
                                        </th>
                                    @endforeach
                                    <th class="right" style="background: #f8fafc;">Moyenne / {{ $maxScore }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $i => $row)
                                    <tr style="animation-delay: {{ min(0.6, $i * 0.03) }}s">
                                        <td class="center gb-sticky-col-1">
                                            @if($row['rank'] == 1)
                                                <span class="gb-rank gb-rank-1">1</span>
                                            @elseif($row['rank'] == 2)
                                                <span class="gb-rank gb-rank-2">2</span>
                                            @elseif($row['rank'] == 3)
                                                <span class="gb-rank gb-rank-3">3</span>
                                            @else
                                                <span class="gb-rank gb-rank-default">{{ $row['rank'] }}</span>
                                            @endif
                                        </td>
                                        <td class="gb-sticky-col-2">
                                            <div style="font-weight: 600; color: #111827;">{{ $row['student']->name }}</div>
                                            <div style="font-size: 0.75rem; color: #6b7280;">{{ $row['student']->registration_number }}</div>
                                        </td>
                                        @foreach ($subjects as $subject)
                                            @php($subjectGrade = $row['subjects']->firstWhere('name', $subject['name']))
                                            <td class="center">
                                                @if($subjectGrade)
                                                    @php($avg = $subjectGrade['average'])
                                                    <span class="gb-grade {{ $avg >= 14 ? 'gb-grade-good' : ($avg >= 10 ? 'gb-grade-avg' : 'gb-grade-bad') }}">
                                                        {{ number_format($avg, 2) }}
                                                    </span>
                                                @else
                                                    <span class="gb-grade-empty">—</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="right" style="background: #f8fafc; font-weight: 700; color: #111827;">
                                            @if($row['average'] === null)
                                                <span class="gb-grade-empty">—</span>
                                            @else
                                                @php($avg = $row['average'])
                                                <span class="gb-grade {{ $avg >= 14 ? 'gb-grade-good' : ($avg >= 10 ? 'gb-grade-avg' : 'gb-grade-bad') }}" style="font-size: 0.9rem;">
                                                    {{ number_format($avg, 2) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $subjects->count() + 3 }}" style="padding: 3rem; text-align: center; color: #6b7280;">
                                            Aucun élève actif dans cette classe.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="gb-card" style="padding: 4rem 2rem; text-align: center; color: #6b7280;">
                    <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; color: #cbd5e1;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Aucune classe sélectionnée</h3>
                    <p>Veuillez choisir une classe dans le filtre ci-dessus pour afficher les bulletins et le classement.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Animation de chargement sur le bouton "Afficher"
        document.getElementById('gb-filter-form').addEventListener('submit', function() {
            var btn = document.getElementById('gb-btn-submit');
            var text = btn.querySelector('.gb-btn-text');
            var spinner = btn.querySelector('.gb-spinner');
            var icon = btn.querySelector('svg');
            
            text.textContent = 'Chargement...';
            spinner.style.display = 'inline-block';
            if(icon) icon.style.display = 'none';
            btn.disabled = true;
        });
    </script>
</x-app-layout>