<x-app-layout>
    {{-- <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                🌍 Tous les articles
            </h2>
            @auth
                <a href="{{ route('posts.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg transition">
                    + Nouvel article
                </a>
            @endauth
        </div>
    </x-slot> --}}

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @forelse($posts as $post)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow mb-6 overflow-hidden hover:shadow-lg transition">

                    {{-- Image de couverture --}}
                    @if($post->cover_image)
                        <img src="{{ Storage::url($post->cover_image) }}"
                             alt="{{ $post->title }}"
                             class="w-full h-56 object-cover">
                    @endif

                    <div class="p-6">
                        {{-- Auteur et date --}}
                        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-2">
                            <span class="font-medium text-indigo-600">{{ $post->user->name }}</span>
                            <span>•</span>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        {{-- Titre --}}
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-600 transition">
                                {{ $post->title }}
                            </a>
                        </h2>

                        {{-- Extrait --}}
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            {{ Str::limit(strip_tags($post->content), 150) }}
                        </p>

                        {{-- Stats et lien --}}
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span>❤️ {{ $post->likes->count() }} likes</span>
                                <span>💬 {{ $post->comments->count() }} commentaires</span>
                            </div>
                            <a href="{{ route('posts.show', $post) }}"
                               class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm transition">
                                Lire la suite →
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-12 text-center">
                    <p class="text-gray-500 dark:text-gray-400 text-lg">Aucun article publié pour le moment.</p>
                    @auth
                        <a href="{{ route('posts.create') }}"
                           class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Soyez le premier à publier !
                        </a>
                    @endauth
                </div>
            @endforelse

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $posts->links() }}
            </div>

        </div>
    </div>
</x-app-layout>