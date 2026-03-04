<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                📋 Mes articles
            </h2>
            <a href="{{ route('posts.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg transition">
                + Nouvel article
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Statistiques rapides --}}
            <div class="grid grid-cols-3 gap-4 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 text-center">
                    <p class="text-3xl font-bold text-indigo-600">{{ $posts->total() }}</p>
                    <p class="text-gray-500 text-sm mt-1">Total articles</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 text-center">
                    <p class="text-3xl font-bold text-green-500">{{ $posts->where('status', 'published')->count() }}</p>
                    <p class="text-gray-500 text-sm mt-1">Publiés</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 text-center">
                    <p class="text-3xl font-bold text-yellow-500">{{ $posts->where('status', 'draft')->count() }}</p>
                    <p class="text-gray-500 text-sm mt-1">Brouillons</p>
                </div>
            </div>

            {{-- Liste des articles --}}
            @forelse($posts as $post)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow mb-4 overflow-hidden">
                    <div class="flex items-center gap-4 p-5">

                        {{-- Miniature --}}
                        @if($post->cover_image)
                            <img src="{{ Storage::url($post->cover_image) }}"
                                 class="w-20 h-16 object-cover rounded-lg flex-shrink-0" alt="">
                        @else
                            <div class="w-20 h-16 bg-gray-100 dark:bg-gray-700 rounded-lg flex-shrink-0 flex items-center justify-center">
                                <span class="text-2xl">📝</span>
                            </div>
                        @endif

                        {{-- Infos article --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 dark:text-white truncate">
                                {{ $post->title }}
                            </h3>
                            <div class="flex items-center gap-3 mt-1">
                                {{-- Badge statut --}}
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $post->status === 'published'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $post->status === 'published' ? '🌍 Publié' : '📝 Brouillon' }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                                <span class="text-xs text-gray-400">❤️ {{ $post->likes->count() }}</span>
                                <span class="text-xs text-gray-400">💬 {{ $post->comments->count() }}</span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="{{ route('posts.show', $post) }}"
                               class="text-gray-500 hover:text-indigo-600 text-sm transition" title="Voir">
                                👁️
                            </a>
                            <a href="{{ route('posts.edit', $post) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white text-sm px-3 py-1 rounded-lg transition">
                                Modifier
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}"
                                  onsubmit="return confirm('Supprimer cet article définitivement ?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-lg transition">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-12 text-center">
                    <p class="text-4xl mb-4">✍️</p>
                    <p class="text-gray-500 text-lg mb-4">Vous n'avez pas encore d'articles.</p>
                    <a href="{{ route('posts.create') }}"
                       class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                        Créer mon premier article
                    </a>
                </div>
            @endforelse

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $posts->links() }}
            </div>

        </div>
    </div>
</x-app-layout>