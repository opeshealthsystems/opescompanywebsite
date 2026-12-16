@php
    $locale = app()->getLocale();
    $isFr   = $locale === 'fr';
    $model  = \App\Models\InternshipApplication::class;

    $phases = [
        [
            $isFr ? 'Mois 1 à 3' : 'Months 1–3',
            $isFr ? 'Formation et certification en ligne' : 'Online training and certification',
            $isFr ? 'Cours en ligne en santé numérique et informatique médicale, avec examens à la Medical Informatics Academy.'
                  : 'Online courses in digital health and medical informatics, with exams at the Medical Informatics Academy.',
        ],
        [
            $isFr ? 'Mois 4 à 6' : 'Months 4–6',
            $isFr ? 'Stage pratique (hybride)' : 'Internship (hybrid)',
            $isFr ? 'Vous serez placé(e) dans les hôpitaux et centres de santé partenaires, avec un suivi en ligne.'
                  : 'You will be placed in our partner hospitals and health centres, with online follow-up.',
        ],
    ];

    $topics = $isFr
        ? ['Fondements de l\'informatique médicale', 'Dossiers médicaux électroniques', 'Interopérabilité et standards (HL7 FHIR)', 'Confidentialité et sécurité des données de santé', 'Qualité et analyse des données', 'Mise en œuvre de la santé numérique dans les établissements']
        : ['Foundations of medical informatics', 'Electronic medical records', 'Interoperability and standards (HL7 FHIR)', 'Health data privacy and security', 'Data quality and analysis', 'Implementing digital health in facilities'];

    $title = $isFr ? 'Stage en santé numérique et informatique médicale' : 'Digital Health & Medical Informatics Internship';
@endphp

<x-layouts.app :title="$title.' — OPES Health Systems'"
               :description="$isFr ? 'Appel aux médecins et infirmiers : stage gratuit de 6 mois en santé numérique et informatique médicale.' : 'Calling doctors and nurses: a free 6-month internship in digital health and medical informatics.'">

<style>
.in-hero { background: var(--surface); padding: 56px 24px 40px; text-align: center; border-bottom: 1px solid #1e293b; }
.in-hero h1 { font-size: clamp(1.7rem, 3vw, 2.4rem); font-weight: 800; color: #f1f5f9; margin-bottom: 12px; }
.in-hero p { color: var(--text-muted); max-width: 620px; margin: 0 auto 20px; line-height: 1.65; }
.in-btn { display: inline-block; background: #69D5F5; color: #0f172a; border: 0; border-radius: 10px; padding: 12px 26px; font-weight: 700; font-family: inherit; cursor: pointer; text-decoration: none; }
.in-wrap { max-width: 760px; margin: 0 auto; padding: 40px 20px 72px; }
.in-wrap h2 { font-size: 1.3rem; font-weight: 800; color: #f1f5f9; margin: 36px 0 14px; }
.in-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.in-card { background: #080e1a; border: 1px solid #1e293b; border-radius: 14px; padding: 22px; color: var(--text-muted); line-height: 1.6; font-size: 0.9rem; }
.in-card h3 { color: #f1f5f9; font-size: 1rem; margin: 6px 0 8px; }
.in-when { color: var(--brand-accent); font-size: 0.8rem; font-weight: 700; }
.in-list { color: var(--text-muted); line-height: 1.9; padding-left: 20px; }
.in-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
.in-field label { font-size: 0.8rem; font-weight: 600; color: #cbd5e1; }
.in-field input, .in-field select, .in-field textarea { background: #0f172a; border: 1px solid #243244; border-radius: 9px; padding: 11px 14px; color: #e2e8f0; font-family: inherit; font-size: 0.9rem; width: 100%; }
.in-check { display: flex; gap: 10px; margin-bottom: 20px; color: var(--text-muted); font-size: 0.85rem; line-height: 1.55; }
.in-err { color: #fca5a5; font-size: 0.78rem; }
.in-ok { border-color: #69D5F5; text-align: center; margin-top: 36px; }
@media (max-width: 620px) { .in-grid { grid-template-columns: 1fr; } }
</style>

<div class="in-hero">
    <h1>{{ $title }}</h1>
    <p>{{ $isFr ? 'Appel à tous les médecins et infirmiers : venez faire votre stage avec nous. Six mois, gratuit et non rémunéré, au format hybride.' : 'Calling all doctors and nurses: come and do your internship with us. Six months, free and unpaid, in a hybrid format.' }}</p>
    <a class="in-btn" href="#apply">{{ $isFr ? 'Postuler' : 'Apply now' }}</a>
</div>

<div class="in-wrap">
    <h2>{{ $isFr ? 'Le programme' : 'The programme' }}</h2>
    <div class="in-grid">
        @foreach($phases as [$when, $name, $text])
            <div class="in-card">
                <span class="in-when">{{ $when }}</span>
                <h3>{{ $name }}</h3>
                <p>{{ $text }}</p>
            </div>
        @endforeach
    </div>

    <h2>{{ $isFr ? 'Votre placement' : 'Your placement' }}</h2>
    <p>{{ $isFr ? 'Pendant le stage, vous serez placé(e) dans les hôpitaux et centres de santé partenaires d\'OPES, où vous aiderez à :' : 'During the internship you will be placed in OPES partner hospitals and health centres, where you will assist with:' }}</p>
    <ul class="in-list">
        @foreach($isFr ? ['L\'enregistrement des patients', 'La création des identifiants de santé (Health ID)', 'La saisie des données', 'Les autres tâches de santé numérique de l\'établissement'] : ['Patient registration', 'Health ID creation', 'Data entry', 'Other digital health tasks at the facility'] as $duty)<li>{{ $duty }}</li>@endforeach
    </ul>

    <h2>{{ $isFr ? 'Ce que vous apprendrez' : 'What you will learn' }}</h2>
    <ul class="in-list">
        @foreach($topics as $topic)<li>{{ $topic }}</li>@endforeach
    </ul>

    <h2>{{ $isFr ? 'Qui peut postuler' : 'Who can apply' }}</h2>
    <p class="in-card">{{ $isFr ? 'Les médecins et les infirmiers, diplômés ou en formation. Il n\'y a ni frais d\'inscription au programme ni allocation.' : 'Doctors and nurses, whether qualified or still in training. There is no programme fee and no stipend.' }}</p>

    <div id="apply">
    @if(session('success'))
        <div class="in-card in-ok">
            <h3>{{ $isFr ? 'Candidature reçue' : 'Application received' }}</h3>
            <p>{{ $isFr ? 'Merci. Notre équipe examinera votre candidature et vous contactera.' : 'Thank you. Our team will review your application and contact you.' }}</p>
        </div>
    @else
        <h2>{{ $isFr ? 'Votre candidature' : 'Your application' }}</h2>
        @if($errors->any())
            <p class="in-err">{{ $isFr ? 'Veuillez corriger les champs indiqués et joindre à nouveau votre CV.' : 'Please correct the fields marked below and attach your CV again.' }}</p>
        @endif

        <form class="in-card" method="POST" action="{{ route('internship.submit', $locale) }}" enctype="multipart/form-data">
            @csrf
            <div class="in-grid">
                @foreach([
                    ['full_name', 'text', 'Full name', 'Nom complet', true],
                    ['email', 'email', 'Email', 'Email', true],
                    ['phone', 'tel', 'Phone / WhatsApp', 'Téléphone / WhatsApp', true],
                    ['city', 'text', 'City', 'Ville', false],
                    ['country', 'text', 'Country', 'Pays', false],
                ] as [$name, $type, $en, $fr, $required])
                    <div class="in-field">
                        <label for="{{ $name }}">{{ $isFr ? $fr : $en }}{{ $required ? ' *' : '' }}</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @required($required)>
                        @error($name)<span class="in-err">{{ $message }}</span>@enderror
                    </div>
                @endforeach

                @foreach([
                    ['profession', 'Profession', 'Profession', $model::$professions],
                    ['stage', 'Level', 'Niveau', $model::$stages],
                ] as [$name, $en, $fr, $options])
                    <div class="in-field">
                        <label for="{{ $name }}">{{ $isFr ? $fr : $en }} *</label>
                        <select id="{{ $name }}" name="{{ $name }}" required>
                            <option value="">—</option>
                            @foreach($options as $key => $labels)
                                <option value="{{ $key }}" @selected(old($name) === $key)>{{ $labels[$isFr ? 'fr' : 'en'] }}</option>
                            @endforeach
                        </select>
                        @error($name)<span class="in-err">{{ $message }}</span>@enderror
                    </div>
                @endforeach

                @foreach([
                    ['institution', 'text', 'School or workplace', 'École ou lieu de travail'],
                    ['licence_number', 'text', 'Professional licence number (if any)', 'Numéro d\'ordre ou de licence (le cas échéant)'],
                    ['preferred_start_date', 'date', 'Preferred start date', 'Date de début souhaitée'],
                ] as [$name, $type, $en, $fr])
                    <div class="in-field">
                        <label for="{{ $name }}">{{ $isFr ? $fr : $en }}</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}">
                        @error($name)<span class="in-err">{{ $message }}</span>@enderror
                    </div>
                @endforeach

                <div class="in-field">
                    <label for="cv">{{ $isFr ? 'CV (PDF ou Word, 5 Mo max.) *' : 'CV (PDF or Word, max 5 MB) *' }}</label>
                    <input id="cv" name="cv" type="file" accept=".pdf,.doc,.docx" required>
                    @error('cv')<span class="in-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="in-field">
                <label for="motivation">{{ $isFr ? 'Pourquoi souhaitez-vous faire ce stage ? *' : 'Why do you want this internship? *' }}</label>
                <textarea id="motivation" name="motivation" rows="5" maxlength="2000" required>{{ old('motivation') }}</textarea>
                @error('motivation')<span class="in-err">{{ $message }}</span>@enderror
            </div>

            <label class="in-check">
                <input type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                <span>{{ $isFr ? 'J\'accepte qu\'OPES Health Systems utilise ces informations pour traiter ma candidature.' : 'I agree that OPES Health Systems may use this information to process my application.' }}</span>
            </label>
            @error('consent')<span class="in-err">{{ $message }}</span>@enderror

            <button class="in-btn" type="submit">{{ $isFr ? 'Envoyer ma candidature' : 'Send application' }}</button>
        </form>
    @endif
    </div>
</div>
</x-layouts.app>
