<x-app-layout>
    <x-slot name="header">
        <div class="crt-header">
            <div class="crt-header-title">
                <div class="crt-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="crt-title">Nouvelle demande d'admission</h2>
                    <p class="crt-subtitle">Remplissez les informations de l'élève et de son tuteur</p>
                </div>
            </div>
            <a href="{{ route('admissions.index') }}" class="crt-btn-ghost">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <style>
        @keyframes crtFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes crtSpin { to { transform: rotate(360deg); } }

        /* Header */
        .crt-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .crt-header-title { display: flex; align-items: center; gap: 1rem; }
        .crt-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #eef2ff, #fae8ff); color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(79,70,229,0.15);
        }
        .crt-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .crt-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }
        
        .crt-btn-ghost {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #fff; color: #374151; border: 1px solid #d1d5db;
            padding: 0.65rem 1.25rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600;
            text-decoration: none; transition: all 0.2s ease;
        }
        .crt-btn-ghost:hover { background: #f9fafb; border-color: #9ca3af; transform: translateY(-1px); }

        /* Barre de progression */
        .crt-progress-wrap {
            position: sticky; top: 0; z-index: 20;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
            padding: 0.85rem 1.25rem; margin-bottom: 1.5rem;
            border-radius: 0.75rem; border: 1px solid #e5e7eb;
            display: flex; align-items: center; gap: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            animation: crtFadeUp 0.4s ease both;
        }
        .crt-progress-label { font-size: 0.75rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap; }
        .crt-progress-track { flex: 1; height: 8px; background: #f3f4f6; border-radius: 999px; overflow: hidden; }
        .crt-progress-bar { height: 100%; background: linear-gradient(90deg, #4f46e5, #7c3aed); border-radius: 999px; transition: width 0.5s cubic-bezier(0.16,1,0.3,1); width: 0%; }
        .crt-progress-pct { font-size: 0.85rem; font-weight: 800; color: #4f46e5; min-width: 3ch; text-align: right; }

        /* Formulaire */
        .crt-card {
            background: #fff; border-radius: 0.85rem; padding: 1.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            animation: crtFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .crt-card:nth-of-type(1) { animation-delay: 0.1s; }
        .crt-card:nth-of-type(2) { animation-delay: 0.15s; }

        .crt-section-header {
            display: flex; align-items: center; gap: 0.75rem;
            padding-bottom: 1rem; margin-bottom: 1.25rem;
            border-bottom: 1px solid #f3f4f6;
        }
        .crt-section-icon {
            width: 42px; height: 42px; border-radius: 0.6rem;
            display: flex; align-items: center; justify-content: center;
        }
        .crt-section-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; margin: 0; }
        .crt-section-desc { font-size: 0.8rem; color: #6b7280; margin: 0.15rem 0 0; }

        .crt-grid { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
        @media (min-width: 640px) { .crt-grid { grid-template-columns: 1fr 1fr; } .crt-col-span-2 { grid-column: span 2; } }

        /* Champs */
        .crt-field { display: flex; flex-direction: column; gap: 0.4rem; }
        .crt-label { font-size: 0.85rem; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.35rem; }
        .crt-label .req { color: #ef4444; }
        
        .crt-input-wrap { position: relative; }
        .crt-input-icon { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; transition: color 0.2s; }
        .crt-input, .crt-select {
            width: 100%; padding: 0.7rem 0.85rem 0.7rem 2.6rem;
            border: 1.5px solid #e5e7eb; border-radius: 0.5rem;
            font-size: 0.9rem; color: #111827; background: #fff;
            transition: all 0.25s ease; box-sizing: border-box;
        }
        .crt-input:focus, .crt-select:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.12); transform: translateY(-1px); }
        .crt-input:focus + .crt-input-icon { color: #6366f1; }
        .crt-input.has-error, .crt-select.has-error { border-color: #ef4444; }
        
        .crt-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.85rem center; background-size: 16px; }
        
        .crt-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.2rem; }

        /* Actions */
        .crt-actions {
            display: flex; justify-content: flex-end; gap: 1rem;
            padding-top: 1.5rem; border-top: 1px solid #e5e7eb;
            animation: crtFadeUp 0.5s ease 0.2s both;
        }
        .crt-btn-cancel {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            background: #fff; color: #374151; border: 1.5px solid #e5e7eb;
            text-decoration: none; cursor: pointer; transition: all 0.2s;
        }
        .crt-btn-cancel:hover { background: #f9fafb; border-color: #d1d5db; transform: translateY(-1px); }

        .crt-btn-submit {
            display: inline-flex; align-items: center; gap: 0.5rem; justify-content: center;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s ease; min-width: 200px;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .crt-btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79,70,229,0.4); }
        .crt-btn-submit:disabled { opacity: 0.8; cursor: not-allowed; }
        .crt-spinner { display: none; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff; border-radius: 50%; animation: crtSpin 0.6s linear infinite; }
        .crt-btn-submit.loading .crt-spinner { display: inline-block; }
        .crt-btn-submit.loading .crt-icon { display: none; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            
            {{-- Barre de progression --}}
            <div class="crt-progress-wrap">
                <span class="crt-progress-label">Progression</span>
                <div class="crt-progress-track">
                    <div class="crt-progress-bar" id="progressBar"></div>
                </div>
                <span class="crt-progress-pct" id="progressPct">0%</span>
            </div>

            <form method="POST" action="{{ route('admissions.store') }}" id="admissionForm" novalidate>
                @csrf

                {{-- SECTION 1 : ÉLÈVE --}}
                <div class="crt-card">
                    <div class="crt-section-header">
                        <div class="crt-section-icon" style="background: #eff6ff; color: #3b82f6;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="crt-section-title">Informations de l'élève</h3>
                            <p class="crt-section-desc">Les champs marqués d'un astérisque (*) sont obligatoires</p>
                        </div>
                    </div>

                    <div class="crt-grid">
                        <div class="crt-field crt-col-span-2">
                            <label for="student_name" class="crt-label">Nom complet <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <input id="student_name" name="student_name" value="{{ old('student_name') }}" required maxlength="255" class="crt-input @error('student_name') has-error @enderror" placeholder="Ex: Aïcha Traoré">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            @error('student_name') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field">
                            <label for="birth_date" class="crt-label">Date de naissance <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required max="{{ today()->toDateString() }}" class="crt-input @error('birth_date') has-error @enderror">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            @error('birth_date') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field">
                            <label for="gender" class="crt-label">Sexe <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <select id="gender" name="gender" required class="crt-select @error('gender') has-error @enderror">
                                    <option value="">— Sélectionner —</option>
                                    <option value="female" @selected(old('gender') === 'female')>Fille</option>
                                    <option value="male" @selected(old('gender') === 'male')>Garçon</option>
                                </select>
                            </div>
                            @error('gender') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field">
                            <label for="email" class="crt-label">Courriel (facultatif)</label>
                            <div class="crt-input-wrap">
                                <input id="email" name="email" type="email" value="{{ old('email') }}" class="crt-input @error('email') has-error @enderror" placeholder="eleve@exemple.com">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            @error('email') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field">
                            <label for="phone" class="crt-label">Téléphone <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <input id="phone" name="phone" value="{{ old('phone') }}" required class="crt-input @error('phone') has-error @enderror" placeholder="+223 70 00 00 00">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            @error('phone') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field crt-col-span-2">
                            <label for="address" class="crt-label">Adresse <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <input id="address" name="address" value="{{ old('address') }}" required class="crt-input @error('address') has-error @enderror" placeholder="Ex: Quartier Badalabougou, Bamako">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            @error('address') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field">
                            <label for="classroom_id" class="crt-label">Classe demandée</label>
                            <div class="crt-input-wrap">
                                <select id="classroom_id" name="classroom_id" class="crt-select @error('classroom_id') has-error @enderror">
                                    <option value="">— À déterminer —</option>
                                    @foreach ($classrooms as $id => $name)
                                        <option value="{{ $id }}" @selected((string) old('classroom_id') === (string) $id)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('classroom_id') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 2 : PARENT / TUTEUR --}}
                <div class="crt-card">
                    <div class="crt-section-header">
                        <div class="crt-section-icon" style="background: #fdf2f8; color: #db2777;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="crt-section-title">Parent ou tuteur</h3>
                            <p class="crt-section-desc">Informations du responsable légal de l'élève</p>
                        </div>
                    </div>

                    <div class="crt-grid">
                        <div class="crt-field">
                            <label for="guardian_name" class="crt-label">Nom complet <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <input id="guardian_name" name="guardian_name" value="{{ old('guardian_name') }}" required class="crt-input @error('guardian_name') has-error @enderror" placeholder="Ex: Moussa Traoré">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            @error('guardian_name') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field">
                            <label for="guardian_phone" class="crt-label">Téléphone <span class="req">*</span></label>
                            <div class="crt-input-wrap">
                                <input id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone') }}" required class="crt-input @error('guardian_phone') has-error @enderror" placeholder="+223 76 00 00 00">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            @error('guardian_phone') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="crt-field crt-col-span-2">
                            <label for="guardian_email" class="crt-label">Courriel</label>
                            <div class="crt-input-wrap">
                                <input id="guardian_email" name="guardian_email" type="email" value="{{ old('guardian_email') }}" class="crt-input @error('guardian_email') has-error @enderror" placeholder="parent@exemple.com">
                                <svg class="crt-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            @error('guardian_email') <span class="crt-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="crt-actions">
                    <a href="{{ route('admissions.index') }}" class="crt-btn-cancel">Annuler</a>
                    <button type="submit" class="crt-btn-submit" id="submitBtn">
                        <svg class="crt-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="crt-spinner"></span>
                        <span class="crt-text">Enregistrer la demande</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('admissionForm');
            const progressBar = document.getElementById('progressBar');
            const progressPct = document.getElementById('progressPct');
            const submitBtn = document.getElementById('submitBtn');
            const requiredInputs = form.querySelectorAll('[required]');

            // Calcul de la progression
            function updateProgress() {
                let filled = 0;
                requiredInputs.forEach(input => {
                    if (input.value.trim() !== '') filled++;
                });
                const pct = Math.round((filled / requiredInputs.length) * 100);
                progressBar.style.width = pct + '%';
                progressPct.textContent = pct + '%';
            }

            // Écouter les changements sur tous les champs
            form.addEventListener('input', updateProgress);
            form.addEventListener('change', updateProgress);

            // Animation de chargement à la soumission
            form.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.querySelector('.crt-text').textContent = 'Enregistrement...';
            });

            // Initialisation
            updateProgress();
        });
    </script>
</x-app-layout>