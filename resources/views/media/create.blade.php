<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter un nouvel événement + photos
        </h2>
    </x-slot>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-2 mb-4 rounded">
            <ul class="text-sm list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="max-w-4xl mx-auto mt-10 bg-white shadow-md rounded-xl p-6">
        @include('media._form', [
            'action' => route('medias.store'),
            'submitLabel' => 'Créer',
            'isEdit' => false,
            'media' => null
        ])
    </div>
</x-app-layout>
