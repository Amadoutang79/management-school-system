<x-app-layout>
    <x-slot name="header">
        <div class="stg-header">
            <div class="stg-header-title">
                <div class="stg-icon-badge">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="stg-title">Paramètres de l'établissement</h2>
                    <p class="stg-subtitle">Configurez les informations globales de votre école</p>
                </div>
            </div>
        </div>
    </x-slot>

    <style>
        /* Animations */
        @keyframes stgFadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes stgSlideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes stgSpin { to { transform: rotate(360deg); } }

        /* En-tête */
        .stg-header { display: flex; justify-content: space-between; align-items: center; }
        .stg-header-title { display: flex; align-items: center; gap: 1rem; }
        .stg-icon-badge {
            width: 52px; height: 52px; border-radius: 0.8rem;
            background: linear-gradient(135deg, #f3e8ff, #e0e7ff); color: #7c3aed;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(124,58,237,0.15);
        }
        .stg-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; }
        .stg-subtitle { font-size: 0.875rem; color: #6b7280; margin: 0.2rem 0 0; }

        /* Alerte Succès */
        .stg-alert-success {
            background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #10b981;
            color: #065f46; padding: 1rem 1.25rem; border-radius: 0.5rem;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; box-shadow: 0 4px 6px -1px rgba(16,185,129,0.1);
            animation: stgSlideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .stg-alert-success button { background: none; border: none; color: #059669; cursor: pointer; padding: 0.2rem; transition: color 0.2s; }
        .stg-alert-success button:hover { color: #047857; }

        /* Cartes de section */
        .stg-card {
            background: #fff; border-radius: 0.85rem; padding: 1.75rem;
            border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 1.25rem;
            animation: stgFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .stg-card:nth-of-type(1) { animation-delay: 0.05s; }
        .stg-card:nth-of-type(2) { animation-delay: 0.1s; }
        .stg-card:nth-of-type(3) { animation-delay: 0.15s; }

        .stg-section-title {
            font-size: 1.05rem; font-weight: 700; color: #1f2937;
            margin: 0 0 1.25rem 0; padding-bottom: 0.75rem;
            border-bottom: 1px solid #f3f4f6;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .stg-section-title svg { color: #6366f1; }

        /* Grille de formulaire */
        .stg-grid { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
        @media (min-width: 640px) {
            .stg-grid { grid-template-columns: 1fr 1fr; }
            .stg-col-span-2 { grid-column: span 2; }
        }

        /* Champs */
        .stg-field { display: flex; flex-direction: column; gap: 0.4rem; }
        .stg-label { font-size: 0.85rem; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.35rem; }
        .stg-label .req { color: #ef4444; }
        
        .stg-input-wrap { position: relative; }
        .stg-input-icon {
            position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%);
            color: #9ca3af; pointer-events: none; transition: color 0.2s;
        }
        .stg-input {
            width: 100%; padding: 0.7rem 0.85rem 0.7rem 2.6rem;
            border: 1.5px solid #e5e7eb; border-radius: 0.5rem;
            font-size: 0.9rem; color: #111827; background: #fff;
            transition: all 0.25s ease; box-sizing: border-box;
        }
        .stg-input:focus {
            outline: none; border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
            transform: translateY(-1px);
        }
        .stg-input:focus + .stg-input-icon { color: #6366f1; }
        
        .stg-input.has-error { border-color: #ef4444; }
        .stg-input.has-error:focus { box-shadow: 0 0 0 4px rgba(239,68,68,0.12); }

        .stg-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.2rem; }
        .stg-hint { font-size: 0.75rem; color: #9ca3af; margin-top: 0.2rem; }

        /* Bouton d'enregistrement */
        .stg-actions {
            display: flex; justify-content: flex-end; gap: 1rem;
            margin-top: 1rem; animation: stgFadeUp 0.5s ease 0.2s both;
        }
        .stg-btn-submit {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff;
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .stg-btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79,70,229,0.4); }
        .stg-btn-submit:disabled { opacity: 0.8; cursor: not-allowed; }
        
        .stg-spinner {
            display: none; width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff;
            border-radius: 50%; animation: stgSpin 0.6s linear infinite;
        }
        .stg-btn-submit.loading .stg-spinner { display: inline-block; }
        .stg-btn-submit.loading .stg-icon { display: none; }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            {{-- Alerte de succès avec bouton fermer --}}
            @if (session('status'))
                <div class="stg-alert-success" id="successAlert">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span style="font-weight: 500;">{{ session('status') }}</span>
                    </div>
                    <button type="button" onclick="document.getElementById('successAlert').style.display='none'">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <form method="POST" action="{{ route('settings.update') }}" id="settingsForm" novalidate>
                @csrf
                @method('PUT')

                {{-- SECTION 1 : IDENTITÉ --}}
                <div class="stg-card">
                    <h3 class="stg-section-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Identité de l'établissement
                    </h3>
                    
                    <div class="stg-grid">
                        {{-- Nom --}}
                        <div class="stg-field stg-col-span-2">
                            <label for="name" class="stg-label">
                                Nom de l'établissement <span class="req">*</span>
                            </label>
                            <div class="stg-input-wrap">
                                <input id="name" name="name" type="text" value="{{ old('name', $settings->name) }}" required
                                       class="stg-input @error('name') has-error @enderror" placeholder="Ex: Complexe Scolaire Les Palmiers">
                                <svg class="stg-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                </svg>
                            </div>
                            @error('name')<span class="stg-error">{{ $message }}</span>@enderror
                        </div>

                        {{-- Adresse --}}
                        <div class="stg-field stg-col-span-2">
                            <label for="address" class="stg-label">
                                Adresse physique <span class="req">*</span>
                            </label>
                            <div class="stg-input-wrap">
                                <input id="address" name="address" type="text" value="{{ old('address', $settings->address) }}" required
                                       class="stg-input @error('address') has-error @enderror" placeholder="Ex: Quartier Badalabougou, Bamako">
                                <svg class="stg-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            @error('address')<span class="stg-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 2 : CONTACT --}}
                <div class="stg-card">
                    <h3 class="stg-section-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Coordonnées
                    </h3>
                    
                    <div class="stg-grid">
                        {{-- Email --}}
                        <div class="stg-field">
                            <label for="email" class="stg-label">
                                Courriel officiel <span class="req">*</span>
                            </label>
                            <div class="stg-input-wrap">
                                <input id="email" name="email" type="email" value="{{ old('email', $settings->email) }}" required
                                       class="stg-input @error('email') has-error @enderror" placeholder="contact@ecole.com">
                                <svg class="stg-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('email')<span class="stg-error">{{ $message }}</span>@enderror
                        </div>

                        {{-- Téléphone --}}
                        <div class="stg-field">
                            <label for="phone" class="stg-label">
                                Téléphone <span class="req">*</span>
                            </label>
                            <div class="stg-input-wrap">
                                <input id="phone" name="phone" type="text" value="{{ old('phone', $settings->phone) }}" required
                                       class="stg-input @error('phone') has-error @enderror" placeholder="+223 70 00 00 00">
                                <svg class="stg-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            @error('phone')<span class="stg-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 3 : PRÉFÉRENCES ACADÉMIQUES --}}
                <div class="stg-card">
                    <h3 class="stg-section-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        Préférences académiques
                    </h3>
                    
                    <div class="stg-grid">
                        {{-- Devise --}}
                        <div class="stg-field">
                            <label for="currency" class="stg-label">
                                Devise (3 lettres) <span class="req">*</span>
                                <span title="Code ISO de la monnaie, ex: XOF, EUR, USD" style="display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; border-radius: 50%; background: #e5e7eb; color: #6b7280; font-size: 10px; font-weight: bold; cursor: help;">?</span>
                            </label>
                            <div class="stg-input-wrap">
                                <input id="currency" name="currency" type="text" value="{{ old('currency', $settings->currency) }}" 
                                       required minlength="3" maxlength="3" style="text-transform: uppercase;"
                                       class="stg-input @error('currency') has-error @enderror" placeholder="XOF">
                                <svg class="stg-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="stg-hint">Exemple : XOF (Franc CFA), EUR (Euro), USD (Dollar).</span>
                            @error('currency')<span class="stg-error">{{ $message }}</span>@enderror
                        </div>

                        {{-- Note Maximale --}}
                        <div class="stg-field">
                            <label for="grading_max" class="stg-label">
                                Note maximale <span class="req">*</span>
                            </label>
                            <div class="stg-input-wrap">
                                <input id="grading_max" name="grading_max" type="number" value="{{ old('grading_max', $settings->grading_max) }}" 
                                       required min="1" max="100"
                                       class="stg-input @error('grading_max') has-error @enderror" placeholder="20">
                                <svg class="stg-input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <span class="stg-hint">Généralement 20 ou 100.</span>
                            @error('grading_max')<span class="stg-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- BOUTON D'ENREGISTREMENT --}}
                <div class="stg-actions">
                    <button type="submit" class="stg-btn-submit" id="submitBtn">
                        <svg class="stg-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="stg-spinner"></span>
                        <span class="stg-text">Enregistrer les paramètres</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('settingsForm');
            const btn = document.getElementById('submitBtn');
            const text = btn.querySelector('.stg-text');

            // Animation au moment de la soumission
            form.addEventListener('submit', function() {
                btn.classList.add('loading');
                btn.disabled = true;
                text.textContent = 'Enregistrement...';
            });

            // Force la devise en majuscules à la saisie
            const currencyInput = document.getElementById('currency');
            if (currencyInput) {
                currencyInput.addEventListener('input', function(e) {
                    e.target.value = e.target.value.toUpperCase();
                });
            }

            // Disparition automatique de l'alerte après 5 secondes
            const alert = document.getElementById('successAlert');
            if (alert) {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => alert.style.display = 'none', 500);
                }, 5000);
            }
        });
    </script>
</x-app-layout>