@php
    $dossier = public_path('cjsen');

    $donnees = [
        'cartes'  => $cartes,
        'zipNom'  => $zipNom,
        'logo'    => 'data:image/png;base64,' . base64_encode(file_get_contents($dossier . '/logo-cjsen.png')),
        'fonts'   => collect([500, 700, 800])->mapWithKeys(fn ($p) => [
            $p => 'data:font/ttf;base64,' . base64_encode(file_get_contents($dossier . "/fonts/Montserrat-{$p}.ttf")),
        ])->all(),
        'siteWeb' => config('cjsen.site_web'),
        'reseaux' => collect(config('cjsen.reseaux'))->map(fn ($r) => config('cjsen.icones.' . $r))->values(),
    ];
    $nb = count($cartes);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $nb > 1 ? "Cartes membres ($nb)" : 'Carte ' . $cartes[0]['code'] }}
            </h2>
            <a href="{{ route('qr.index') }}" class="text-sm text-indigo-600 hover:underline">← QR codes</a>
        </div>
    </x-slot>

    <style>
        .cj-apercu { display: grid; gap: 20px; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .cj-apercu canvas { display: block; width: 100%; height: auto; border-radius: 14px; box-shadow: 0 6px 24px rgba(19, 41, 74, .18); }
        .cj-titre { font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #4b5563; margin: 0 0 8px; }
        .cj-piste { height: 8px; border-radius: 4px; background: #e5e7eb; overflow: hidden; }
        #progression { height: 100%; width: 0; border-radius: 4px; background: #003366; }
        @media screen and (prefers-reduced-motion: no-preference) {
            .cj-apercu > div { animation: cj-entree .7s cubic-bezier(.2, .7, .2, 1) both; }
            .cj-apercu > div:nth-child(2) { animation-delay: .12s; }
            .cj-apercu canvas { transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s; }
            .cj-apercu canvas:hover { transform: translateY(-4px) rotate(-.4deg); box-shadow: 0 14px 34px rgba(19, 41, 74, .24); }
            #progression { transition: width .3s ease-out; }
            @keyframes cj-entree { from { opacity: 0; transform: translateY(16px) scale(.98); } to { opacity: 1; transform: none; } }
        }
    </style>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('error'))
                <div class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
            @endif

            <div class="bg-white p-5 rounded shadow space-y-4">
                <p class="text-sm text-gray-600">
                    @if ($nb > 1)
                        {{ $nb }} cartes : <span class="font-mono">{{ $cartes[0]['code'] }}</span> à
                        <span class="font-mono">{{ $cartes[$nb - 1]['code'] }}</span>.
                        Aperçu de la première carte ci-dessous.
                    @else
                        Carte <span class="font-mono">{{ $cartes[0]['code'] }}</span>, recto et verso.
                    @endif
                </p>

                <div class="cj-apercu">
                    <div><p class="cj-titre">Recto</p><div id="apercu-recto"></div></div>
                    <div><p class="cj-titre">Verso</p><div id="apercu-verso"></div></div>
                </div>

                <div class="space-y-3 pt-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <button id="btn-generer" type="button" disabled
                                class="px-5 py-2 text-white rounded-md text-sm disabled:opacity-50"
                                style="background-color: rgb(0 51 102);">
                            {{ $nb > 1 ? "Télécharger le ZIP ($nb PDF)" : 'Télécharger le PDF' }}
                        </button>
                        <span id="statut" class="text-sm text-gray-600" aria-live="polite">Préparation…</span>
                    </div>
                    @if ($nb > 1)
                        <div class="cj-piste"><div id="progression"></div></div>
                    @else
                        <div id="progression" hidden></div>
                    @endif
                    <p class="text-xs text-gray-500">
                        Chaque PDF contient 2 pages (recto puis verso) au format 85,6 × 54 mm, prêtes pour l'impression.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>window.CJSEN = @json($donnees);</script>
    <script>{!! file_get_contents($dossier . '/qrcode.js') !!}</script>
    <script>{!! file_get_contents($dossier . '/generateur.js') !!}</script>
</x-app-layout>
