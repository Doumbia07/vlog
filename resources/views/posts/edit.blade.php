<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                ✏️ Modifier l'article
            </h2>
            <a href="{{ route('posts.show', $post) }}" class="text-sm text-indigo-600 hover:underline">← Retour</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-8">

                <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Titre --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Titre *
                        </label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contenu --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Contenu *
                        </label>
                        <textarea name="content" rows="10"
                                  class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-y">{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Image de couverture actuelle --}}
                    @if($post->cover_image)
                        <div class="mb-4">
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Image de couverture actuelle :
                            </p>
                            <img src="{{ Storage::url($post->cover_image) }}"
                                 class="h-40 rounded-lg object-cover" alt="Cover actuelle">
                        </div>
                    @endif

                    {{-- Nouvelle image de couverture --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            {{ $post->cover_image ? 'Remplacer l\'image de couverture' : 'Image de couverture' }}
                        </label>
                        <input type="file" name="cover_image" accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('cover_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Images supplémentaires existantes --}}
                    @if($post->images->count() > 0)
                        <div class="mb-4">
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Images existantes :
                            </p>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach($post->images as $image)
                                    <img src="{{ Storage::url($image->image_path) }}"
                                         class="h-24 w-full rounded-lg object-cover" alt="Image">
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Ajouter d'autres images --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Ajouter des images supplémentaires
                        </label>
                        <input type="file" name="images[]" accept="image/*" multiple
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    {{-- Statut --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Statut *
                        </label>
                        <select name="status"
                                class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>
                                📝 Brouillon (non visible)
                            </option>
                            <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>
                                🌍 Publié (visible par tous)
                            </option>
                        </select>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-2 rounded-lg transition">
                            💾 Sauvegarder
                        </button>
                        <a href="{{ route('posts.show', $post) }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2 rounded-lg transition">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>