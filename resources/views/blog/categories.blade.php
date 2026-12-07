<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catégories du blog</h2>
            <a href="{{ route('blogs.index') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                ← Retour aux articles
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-10 space-y-6 px-2">

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded text-sm">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ajout --}}
        <form action="{{ route('blog-categories.store') }}" method="POST"
            class="bg-white shadow-md rounded-lg p-6 flex flex-wrap gap-3">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required
                placeholder="Nom de la nouvelle catégorie"
                class="flex-1 min-w-[200px] p-2 border rounded">
            <button type="submit"
                class="bg-[#003366] hover:bg-[#002244] text-white font-semibold px-4 py-2 rounded">
                ➕ Ajouter
            </button>
        </form>

        {{-- Liste --}}
        <div class="bg-white shadow-md rounded-lg divide-y">
            @forelse ($categories as $category)
                <div class="p-4 flex flex-wrap items-center gap-3">
                    <form action="{{ route('blog-categories.update', $category) }}" method="POST"
                        class="flex flex-1 min-w-[260px] items-center gap-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $category->name }}" maxlength="100" required
                            class="flex-1 p-2 border rounded">
                        <span class="text-sm text-gray-500 whitespace-nowrap">
                            {{ $category->blogs_count }} article{{ $category->blogs_count > 1 ? 's' : '' }}
                        </span>
                        <button type="submit" class="text-yellow-600 font-semibold hover:underline whitespace-nowrap">
                            💾 Enregistrer
                        </button>
                    </form>

                    <form action="{{ route('blog-categories.destroy', $category) }}" method="POST"
                        onsubmit="return confirm('Supprimer cette catégorie ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 font-semibold hover:underline">🗑️</button>
                    </form>
                </div>
            @empty
                <p class="p-6 text-center text-gray-500">Aucune catégorie pour le moment.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
