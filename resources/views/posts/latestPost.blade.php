<!-- DERNIERS POSTS (les 3 plus récents) -->
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Derniers posts</span>
        <div class="flex-1 h-px bg-forest/15"></div>
        <a href="{{ route('posts.index') }}" class="tag text-xs font-semibold uppercase text-forest hover:text-moss transition-colors duration-200">Tout le blog &rarr;</a>
    </div>

    @include('posts._index')