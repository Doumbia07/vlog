<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight truncate">
                {{ $post->title }}
            </h2>
            <a href="{{ route('home') }}" class="text-sm text-indigo-600 hover:underline">← Retour</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Article principal --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden mb-8">

                {{-- Image de couverture --}}
                @if($post->cover_image)
                    <img src="{{ Storage::url($post->cover_image) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-72 object-cover">
                @endif

                <div class="p-8">
                    {{-- Auteur, date, actions --}}
                    <div class="flex justify-between items-start mb-4">
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            <span class="font-semibold text-indigo-600 text-base">{{ $post->user->name }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $post->created_at->format('d/m/Y à H:i') }}</span>
                        </div>

                        {{-- Boutons modifier/supprimer pour l'auteur --}}
                        @auth
                            @if(auth()->id() === $post->user_id)
                                <div class="flex gap-2">
                                    <a href="{{ route('posts.edit', $post) }}"
                                       class="bg-yellow-400 hover:bg-yellow-500 text-white text-sm px-3 py-1 rounded-lg transition">
                                        ✏️ Modifier
                                    </a>
                                    <form method="POST" action="{{ route('posts.destroy', $post) }}"
                                          onsubmit="return confirm('Supprimer cet article ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-lg transition">
                                            🗑️ Supprimer
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>

                    {{-- Titre --}}
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">
                        {{ $post->title }}
                    </h1>

                    {{-- Contenu --}}
                    <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    {{-- Images supplémentaires --}}
                    @if($post->images->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
                            @foreach($post->images as $image)
                                <img src="{{ Storage::url($image->image_path) }}"
                                     alt="Image article"
                                     class="rounded-lg w-full h-40 object-cover hover:opacity-90 transition cursor-pointer">
                            @endforeach
                        </div>
                    @endif

                    {{-- Bouton Like --}}
                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        @auth
                            <form method="POST" action="{{ route('posts.like', $post) }}">
                                @csrf
                                <button class="{{ $post->isLikedBy(auth()->id()) ? 'bg-red-500 hover:bg-red-600' : 'bg-gray-200 hover:bg-red-400' }} text-white px-4 py-2 rounded-lg transition font-semibold">
                                    ❤️ {{ $post->likes->count() }} {{ $post->isLikedBy(auth()->id()) ? 'Aimé' : 'Aimer' }}
                                </button>
                            </form>
                        @else
                            <span class="text-gray-500">❤️ {{ $post->likes->count() }} likes</span>
                        @endauth
                        <span class="text-gray-500 text-sm">💬 {{ $post->comments->count() }} commentaires</span>
                    </div>
                </div>
            </div>

            {{-- Section commentaires --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
                    💬 Commentaires ({{ $post->comments->count() }})
                </h3>

                {{-- Liste des commentaires --}}
                @forelse($post->comments as $comment)
                    <div class="border-b border-gray-100 dark:border-gray-700 pb-4 mb-4 last:border-0 last:mb-0">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-semibold text-indigo-600 text-sm">{{ $comment->user->name }}</span>
                                <span class="text-gray-400 text-xs ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            @auth
                                @if(auth()->id() === $comment->user_id)
                                    <form method="POST"
                                          action="{{ route('comments.destroy', [$post, $comment]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-400 hover:text-red-600 text-xs transition">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 mt-1">{{ $comment->content }}</p>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Aucun commentaire. Soyez le premier !</p>
                @endforelse
            </div>

            {{-- Formulaire commentaire --}}
            @auth
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Laisser un commentaire</h3>
                    <form method="POST" action="{{ route('comments.store', $post) }}">
                        @csrf
                        <textarea name="content" rows="3"
                                  placeholder="Votre commentaire..."
                                  class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 text-gray-800 dark:text-gray-200 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-none">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <button type="submit"
                                class="mt-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                            Publier
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center">
                    <p class="text-gray-500">
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-semibold">Connectez-vous</a>
                        pour laisser un commentaire.
                    </p>
                </div>
            @endauth

        </div>
    </div>
</x-app-layout>