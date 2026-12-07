@php
    $logo = public_path('cjsen/logo-cjsen.png');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            Sen Carrefour Jeunesse
        </h2>
    </x-slot>

    <style>
        .cj-acces { border-top: 6px solid #003366; }
        .cj-logo { display: block; max-width: 150px; height: auto; margin: 0 auto; }
        .cj-cadenas { width: 64px; height: 64px; margin: 0 auto; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #e6eef7; color: #003366; }
        @media screen and (prefers-reduced-motion: no-preference) {
            .cj-acces { animation: cj-entree .7s cubic-bezier(.2, .7, .2, 1) both; }
            .cj-cadenas { animation: cj-pop .5s .3s cubic-bezier(.3, 1.6, .5, 1) both; }
            @keyframes cj-entree { from { opacity: 0; transform: translateY(16px) scale(.98); } to { opacity: 1; transform: none; } }
            @keyframes cj-pop { from { opacity: 0; transform: scale(.5); } to { opacity: 1; transform: none; } }
        }
    </style>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">
            <div class="cj-acces bg-white p-6 rounded shadow space-y-4 text-center">

                @if (file_exists($logo))
                    <img class="cj-logo" alt="Sen Carrefour Jeunesse"
                         src="data:image/png;base64,{{ base64_encode(file_get_contents($logo)) }}">
                @endif

                <div class="cj-cadenas" aria-hidden="true">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold" style="color: #003366;">Accès non autorisé</h3>

                <p class="text-gray-700">
                    Vous n'avez pas l'autorisation de consulter les informations des membres.
                </p>
                <p class="text-sm text-gray-500">
                    Ces informations sont <strong>confidentielles</strong> et réservées aux administrateurs.
                </p>

                <div class="space-y-3 pt-2">
                    <a href="{{ route('site.accueil') }}"
                       class="inline-block px-5 py-2 text-white rounded-md text-sm"
                       style="background-color: rgb(0 51 102);">
                        Visiter notre site
                    </a>
                    <div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
