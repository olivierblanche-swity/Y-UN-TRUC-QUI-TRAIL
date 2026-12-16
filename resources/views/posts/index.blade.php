@extends('templates.default')

@section('title', 'Qui je suis')

@section('hero')
<!-- HERO -->
    <section class="bg-forest relative overflow-hidden">
        <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 1200 180" preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg">
            <polygon
                points="0,180 0,120 100,80 200,100 320,40 440,90 520,20 600,60 700,10 820,55 920,30 1020,70 1100,45 1200,80 1200,180"
                fill="#3D5040" opacity="0.6" />
            <polygon
                points="0,180 0,140 150,100 280,120 380,70 480,110 580,50 680,85 780,40 900,75 1020,55 1120,90 1200,65 1200,180"
                fill="#2C3B2D" />
        </svg>
        <div class="relative z-10 max-w-5xl mx-auto px-5 pt-16 pb-28">
            <div class="flex flex-wrap gap-2 mb-5">
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#wild-life</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#vegan-style</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#mountains</span>
                <span
                    class="tag text-xs font-semibold uppercase px-3 py-1 bg-moss/20 text-moss rounded-sm border border-moss/30">#trek</span>
            </div>
            <h1 class="font-display text-5xl md:text-6xl font-black italic text-linen leading-none mb-4">
                Notre <span class="text-moss">boutique.</span>
            </h1>
            <p class="text-fog/70 max-w-md text-base leading-relaxed">
                Le matériel testé sur les sentiers, choisi pour durer et respecter ce qu'on traverse.
            </p>
        </div>
    </section>
@endsection

@section('content')

 <!-- SECTION LABEL -->
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Tous les posts</span>
        <div class="flex-1 h-px bg-forest/15"></div>
    </div>

    <!-- GRILLE CARDS -->
    <div class="max-w-5xl mx-auto px-5 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Vegan Style</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Recette Chili Sin Carne
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Le plat idéal à préparer la veille d'une sortie longue : riche en protéines végétales et encore meilleur réchauffé...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Wild Life</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Le tour des Écrins
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Découvrez le GR® 54, Tour de l'Oisans et des Écrins, au cœur du Parc national des Écrins...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Trail Running</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Préparer son premier trail de 20 km
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Passer de la course sur route au trail demande surtout de l'humilité : le dénivelé change tout...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Bivouac</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Bivouac en Fagne : les bons gestes
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    En Belgique, le bivouac n'est autorisé que dans des zones balisées. Les Hautes Fagnes en comptent plusieurs...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Wild Life</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Observer le cerf pendant le brame
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    De mi-septembre à mi-octobre, les forêts ardennaises résonnent du brame du cerf...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

            <article class="bg-moss/10 border border-moss/30 rounded-xl p-5 card-lift group flex-1">
                <span class="tag text-xs font-semibold uppercase text-stone tracking-widest block mb-3">Vegan Style</span>
                <h2 class="font-display text-xl font-bold italic leading-snug mb-2 group-hover:text-forest transition-colors duration-200">
                    Barres énergétiques maison dattes et noix de cajou
                </h2>
                <p class="text-stone text-sm leading-relaxed mb-4">
                    Fini les barres du commerce bourrées de sucres ajoutés. Ces barres crues se préparent en 15 minutes...
                </p>
                <a href="post.html"
                    class="inline-flex items-center gap-1.5 tag text-xs font-semibold uppercase text-forest hover:gap-3 transition-all duration-200">
                    Lire
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </article>

        </div>
    </div>
@endsection