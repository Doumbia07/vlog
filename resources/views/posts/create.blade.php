<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                ✍️ Créer un article
            </h2>
            
            <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:underline">
                ← Retour
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-8">
                <form 
                    method="POST" 
                    action="{{ route('posts.store') }}" 
                    enctype="multipart/form-data"
                >
                    @csrf

                    <!-- Titre -->
                    <div class="mb-5">
                        <label 
                            for="title" 
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"
                        >
                            Titre *
                        </label>
                        
                        <input 
                            type="text" 
                            name="title" 
                            id="title"
                            value="{{ old('title') }}"
                            placeholder="Titre de votre article..."
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        >
                        
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contenu -->
                    <div class="mb-5">
                        <label 
                            for="content" 
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"
                        >
                            Contenu *
                        </label>
                        
                        <textarea 
                            name="content" 
                            id="content"
                            rows="10"
                            placeholder="Écrivez votre article ici..."
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-y"
                        >{{ old('content') }}</textarea>
                        
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image de couverture -->
                    <div class="mb-5">
                        <label 
                            for="cover_image" 
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"
                        >
                            Image de couverture
                        </label>
                        
                        <input 
                            type="file" 
                            name="cover_image" 
                            id="cover_image"
                            accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                        >
                        
                        @error('cover_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Images supplémentaires -->
                    <div class="mb-5">
                        <label 
                            for="images" 
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"
                        >
                            Images supplémentaires (plusieurs possibles)
                        </label>
                        
                        <input 
                            type="file" 
                            name="images[]" 
                            id="images"
                            accept="image/*" 
                            multiple
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                        >
                        
                        @error('images.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Statut -->
                    <div class="mb-6">
                        <label 
                            for="status" 
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1"
                        >
                            Statut *
                        </label>
                        
                        <select 
                            name="status" 
                            id="status"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        >
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                                📝 Brouillon (non visible)
                            </option>
                            
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                                🌍 Publié (visible par tous)
                            </option>
                        </select>
                        
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex gap-3">
                        <button 
                            type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-2 rounded-lg transition"
                        >
                            Publier l'article
                        </button>
                        
                        <a 
                            href="{{ route('dashboard') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2 rounded-lg transition"
                        >
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>