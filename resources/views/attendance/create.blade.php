<x-app-layout>
    <x-slot name="header">
        <div class="att-header">
            <div class="att-header-title">
                <div class="att-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="att-title">Appel de classe</h2>
                    <p class="att-subtitle">Sélectionnez une classe et marquez les présences</p>
                </div>
            </div>
            <a href="{{ route('attendances.index') }}" class="att-btn-ghost">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Historique
            </a>
        </div>
    </x-slot>

    <style>
        @keyframes attFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes attSpin { to { transform: rotate(360deg); } }

        .att-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .att-header-title { display: flex; align-items: center; gap: 1rem; }
        .att-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #eff6ff, #e0e7ff); color: #2563eb;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(37,99,235,0.15);
        }
        .att-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .att-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .att-btn-ghost {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #fff; color: #374151; border: 1px solid #d1d5db;
            padding: 0.6rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s ease;
        }
        .att-btn-ghost:hover { background: #f9fafb; border-color: #9ca3af; transform: translateY(-1px); }

        /* Filtres */
        .att-filter-bar {
            display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem;
            background: #fff; padding: 1.25rem; border-radius: 0.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem; animation: attFadeUp 0.4s ease both;
        }
        .att-field { display: flex; flex-direction: column; gap: 0.35rem; }
        .att-field label { font-size: 0.8rem; font-weight: 600; color: #4b5563; }
        .att-input {
            padding: 0.65rem 0.85rem; border: 1px solid #d1d5db; border-radius: 0.5rem;
            font-size: 0.875rem; color: #111827; transition: all 0.2s;
        }
        .att-input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        
        .att-btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #1f2937; color: #fff;
            padding: 0.65rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s;
        }
        .att-btn-primary:hover { background: #111827; transform: translateY(-1px); }

        /* Tableau */
        .att-card {
            background: #fff; border-radius: 0.75rem; overflow: hidden;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            animation: attFadeUp 0.5s ease 0.1s both;
        }
        .att-table-wrap { overflow-x: auto; max-height: 60vh; }
        .att-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        .att-table thead th {
            position: sticky; top: 0; z-index: 10; background: #f8fafc;
            padding: 0.85rem 1.5rem; text-align: left;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            color: #64748b; letter-spacing: 0.05em; border-bottom: 2px solid #e2e8f0;
        }
        
        .att-table tbody tr {
            border-bottom: 1px solid #f1f5f9; transition: all 0.2s;
            opacity: 0; animation: attFadeUp 0.4s ease forwards;
        }
        .att-table tbody tr:hover { background: #f8fafc; }
        .att-table tbody td { padding: 0.75rem 1.5rem; font-size: 0.875rem; color: #334155; vertical-align: middle; }

        /* Boutons de statut (Pills) */
        .att-status-group { display: flex; gap: 0.35rem; }
        .att-radio-label {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem;
            padding: 0.45rem 0.85rem; border-radius: 0.4rem; font-size: 0.8rem; font-weight: 600;
            cursor: pointer; border: 1.5px solid #e5e7eb; background: #fff; color: #6b7280;
            transition: all 0.2s ease; user-select: none;
        }
        .att-radio-label input[type="radio"] { display: none; }
        
        /* Couleurs au survol et à la sélection */
        .att-radio-label:hover { border-color: #d1d5db; background: #f9fafb; }
        
        .att-radio-label.present.selected { background: #ecfdf5; color: #059669; border-color: #10b981; box-shadow: 0 0 0 2px rgba(16,185,129,0.15); }
        .att-radio-label.absent.selected { background: #fef2f2; color: #dc2626; border-color: #ef4444; box-shadow: 0 0 0 2px rgba(239,68,68,0.15); }
        .att-radio-label.late.selected { background: #fffbeb; color: #d97706; border-color: #f59e0b; box-shadow: 0 0 0 2px rgba(245,158,11,0.15); }
        .att-radio-label.excused.selected { background: #eff6ff; color: #2563eb; border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.15); }

        .att-justification {
            width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.4rem;
            font-size: 0.8rem; color: #111827; transition: all 0.2s; background: #f8fafc;
        }
        .att-justification:focus { outline: none; border-color: #6366f1; background: #fff; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        .att-justification:disabled { opacity: 0.5; cursor: not-allowed; }

        /* Barre de validation collante */
        .att-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 1.5rem; background: #f8fafc; border-top: 1px solid #e2e8f0;
            position: sticky; bottom: 0; z-index: 20;
        }
        .att-footer-info { font-size: 0.85rem; color: #475569; font-weight: 500; }
        .att-btn-submit {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.65rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .att-btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(79,70,229,0.4); }
        .att-btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }
        .att-spinner { display: none; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: attSpin 0.6s linear infinite; }
        .att-btn-submit.loading .att-spinner { display: inline-block; }

        /* Bouton d'action rapide */
        .att-quick-action {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1rem; padding: 0 0.5rem;
        }
        .att-btn-mark-all {
            display: inline-flex; align-items: center; gap: 0.35rem;
            background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;
            padding: 0.5rem 1rem; border-radius: 0.4rem; font-size: 0.8rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .att-btn-mark-all:hover { background: #d1fae5; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            
            {{-- Formulaire de sélection --}}
            <form method="GET" action="{{ route('attendances.create') }}" class="att-filter-bar">
                <div class="att-field">
                    <label for="date">Date de l'appel</label>
                    <input id="date" name="date" type="date" value="{{ $date }}" required class="att-input">
                </div>
                <div class="att-field">
                    <label for="classroom_id">Classe</label>
                    <select id="classroom_id" name="classroom_id" required class="att-input" style="min-width: 200px;">
                        <option value="">— Sélectionner —</option>
                        @foreach ($classrooms as $id => $name)
                            <option value="{{ $id }}" @selected((string) $classroomId === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="att-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Charger les élèves
                </button>
            </form>

            @error('records')
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #ef4444;">
                    {{ $message }}
                </div>
            @enderror

            @if ($classroomId)
                @if ($students->isEmpty())
                    <div style="background: #fffbeb; color: #92400e; padding: 1rem; border-radius: 0.5rem; border-left: 4px solid #f59e0b;">
                        Aucun élève n'est inscrit dans cette classe.
                    </div>
                @else
                    <div class="att-quick-action">
                        <div style="font-size: 0.9rem; font-weight: 600; color: #475569;">
                            {{ $students->count() }} élève(s) à marquer
                        </div>
                        <button type="button" class="att-btn-mark-all" id="markAllBtn">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tout marquer Présent
                        </button>
                    </div>

                    <form method="POST" action="{{ route('attendances.store') }}" class="att-card" id="attendanceForm">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="classroom_id" value="{{ $classroomId }}">
                        
                        <div class="att-table-wrap">
                            <table class="att-table">
                                <thead>
                                    <tr>
                                        <th style="width: 30%;">Élève</th>
                                        <th style="width: 45%; text-align: center;">Statut</th>
                                        <th style="width: 25%;">Justification / Remarque</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($students as $i => $student)
                                        @php
                                            $record = $student->attendanceRecords->first();
                                            $currentStatus = old("records.{$student->id}.status", $record?->status ?? 'present'); // Par défaut : présent
                                            $currentJust = old("records.{$student->id}.justification", $record?->justification);
                                        @endphp
                                        <tr style="animation-delay: {{ min(0.5, $i * 0.03) }}s;">
                                            <td>
                                                <div style="font-weight: 600; color: #111827;">{{ $student->name }}</div>
                                                <div style="font-size: 0.75rem; color: #6b7280;">{{ $student->registration_number ?? '' }}</div>
                                            </td>
                                            <td>
                                                <div class="att-status-group">
                                                    {{-- Présent --}}
                                                    <label class="att-radio-label present {{ $currentStatus === 'present' ? 'selected' : '' }}">
                                                        <input type="radio" name="records[{{ $student->id }}][status]" value="present" @checked($currentStatus === 'present')>
                                                        Présent
                                                    </label>
                                                    {{-- Absent --}}
                                                    <label class="att-radio-label absent {{ $currentStatus === 'absent' ? 'selected' : '' }}">
                                                        <input type="radio" name="records[{{ $student->id }}][status]" value="absent" @checked($currentStatus === 'absent')>
                                                        Absent
                                                    </label>
                                                    {{-- Retard --}}
                                                    <label class="att-radio-label late {{ $currentStatus === 'late' ? 'selected' : '' }}">
                                                        <input type="radio" name="records[{{ $student->id }}][status]" value="late" @checked($currentStatus === 'late')>
                                                        Retard
                                                    </label>
                                                    {{-- Excusé --}}
                                                    <label class="att-radio-label excused {{ $currentStatus === 'excused' ? 'selected' : '' }}">
                                                        <input type="radio" name="records[{{ $student->id }}][status]" value="excused" @checked($currentStatus === 'excused')>
                                                        Excusé
                                                    </label>
                                                </div>
                                                @error("records.{$student->id}.status")
                                                    <p style="font-size: 0.75rem; color: #dc2626; margin-top: 4px;">{{ $message }}</p>
                                                @enderror
                                            </td>
                                            <td>
                                                <input type="text" name="records[{{ $student->id }}][justification]" 
                                                       value="{{ $currentJust }}" maxlength="1000" 
                                                       class="att-justification" 
                                                       placeholder="Ex: Maladie, Rendez-vous..."
                                                       {{ in_array($currentStatus, ['present']) ? 'disabled' : '' }}>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="att-footer">
                            <div class="att-footer-info">
                                <span id="markedCount">{{ $students->count() }}</span> / {{ $students->count() }} marqués
                            </div>
                            <button type="submit" class="att-btn-submit" id="submitBtn">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="att-icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="att-spinner"></span>
                                <span class="att-text">Enregistrer l'appel</span>
                            </button>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('attendanceForm');
            if (!form) return;

            const submitBtn = document.getElementById('submitBtn');

            // 1. Gestion visuelle des boutons de statut (Pills)
            form.querySelectorAll('.att-radio-label input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    // Retirer la classe 'selected' de tous les labels du même groupe
                    const group = this.closest('.att-status-group');
                    group.querySelectorAll('.att-radio-label').forEach(l => l.classList.remove('selected'));
                    
                    // Ajouter au label cliqué
                    this.closest('.att-radio-label').classList.add('selected');

                    // Activer/Désactiver la justification si "Présent" est sélectionné
                    const row = this.closest('tr');
                    const justificationInput = row.querySelector('.att-justification');
                    if (this.value === 'present') {
                        justificationInput.disabled = true;
                        // justificationInput.value = ''; // Optionnel : vider si on remet présent
                    } else {
                        justificationInput.disabled = false;
                    }
                });
            });

            // 2. Bouton "Tout marquer Présent"
            document.getElementById('markAllBtn').addEventListener('click', function() {
                form.querySelectorAll('input[type="radio"][value="present"]').forEach(radio => {
                    radio.checked = true;
                    // Déclencher manuellement l'événement change
                    radio.dispatchEvent(new Event('change'));
                });
            });

            // 3. Animation de chargement au moment de sauvegarder
            form.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.querySelector('.att-text').textContent = 'Enregistrement...';
            });
        });
    </script>
</x-app-layout>