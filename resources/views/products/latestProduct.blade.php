<!-- DERNIERS PRODUITS (les 3 plus récents) -->
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Derniers produits</span>
        <div class="flex-1 h-px bg-forest/15"></div>
        <a href="{{ route('products.index') }}" class="tag text-xs font-semibold uppercase text-forest hover:text-moss transition-colors duration-200">Toute la boutique &rarr;</a>
    </div>

    @include('products._index')