<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $card->name }} est un membre de Sen Carrefour Jeunesse.
            </h2>

            <a href="{{ route('qr.index') }}"
                class="bg-[#003366] text-white text-sm px-4 py-2 rounded-md hover:bg-[#002244] transition">
                ➕ Nouveau Qr Code
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-10 p-6 bg-white rounded shadow">

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <!-- En-tête avec avatar -->
        <div class="flex items-center gap-4 mb-6">
            @if($card->avatar)
                <img src="{{ asset('public/storage/' . $card->avatar) }}" alt="Avatar de {{ $card->name }}"
                    class="w-24 h-24 rounded-full border-4 border-yellow-400 object-cover" />
            @else
                <div class="w-24 h-24 rounded-full border-4 border-yellow-400 bg-gray-200 flex items-center justify-center text-2xl font-bold text-gray-500">
                    {{ mb_strtoupper(mb_substr($card->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2 class="text-2xl font-bold">{{ $card->name }}</h2>

                @if($card->honorMember === "Membre d'honneur")
                    <span class="text-yellow-500 font-semibold text-sm">Membre d'honneur</span>
                @else
                    <p class="text-gray-600">{{ ucfirst($card->role) }}</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-gray-800 text-sm">
            <!-- Colonne 1 : Informations personnelles -->
            <div class="space-y-2">
                <h3 class="font-semibold text-lg text-blue-900 mb-2">Informations personnelles</h3>

                @if($card->gender)
                    <p><strong>Sexe :</strong> {{ ucfirst($card->gender) }}</p>
                @endif
                @if($card->birthdate)
                    <p><strong>Date de naissance :</strong>
                        {{ \Carbon\Carbon::parse($card->birthdate)->format('d/m/Y') }}</p>
                @endif
                @if($card->nationality)
                    <p><strong>Nationalité :</strong> {{ $card->nationality }}</p>
                @endif
                @if($card->address)
                    <p><strong>Adresse :</strong> {{ $card->address }}</p>
                @endif
                @if($card->region)
                    <p><strong>Région :</strong> {{ $card->region }}</p>
                @endif
                @if($card->city)
                    <p><strong>Ville :</strong> {{ $card->city }}</p>
                @endif
            </div>

            <!-- Colonne 2 : Coordonnées -->
            <div class="space-y-2">
                <h3 class="font-semibold text-lg text-blue-900 mb-2">Coordonnées</h3>

                @if($card->serial_number)
                    <p><strong>Matricule :</strong> {{ $card->serial_number }}</p>
                @endif
                @if($card->phone)
                    <p><strong>Téléphone :</strong> {{ $card->phone }}</p>
                @endif
                @if($card->email)
                    <p><strong>Email :</strong> {{ $card->email }}</p>
                @endif
                @if($card->whatsapp)
                    <p><strong>WhatsApp :</strong> {{ $card->whatsapp }}</p>
                @endif
            </div>
        </div>

        <!-- Boutons -->
        <div class="mt-6 flex gap-4 justify-center">
            <a href="{{ route('qr.index') }}" class="text-blue-600 hover:underline">⬅️ Retour à la liste</a>
            <a href="{{ route('cards.edit', $card) }}" class="text-yellow-600 hover:underline">✏️ Modifier</a>

            <form action="{{ route('cards.destroy', $card) }}" method="POST"
                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette carte ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">🗑️ Supprimer</button>
            </form>
        </div>
    </div>
</x-app-layout>
