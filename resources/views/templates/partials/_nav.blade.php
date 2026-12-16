{{-- routeIs() teste le nom de la route courante : posts.* et products.* couvrent liste et détail. --}}
{{-- Les couleurs actives et inactives sont séparées pour éviter les classes contradictoires. --}}
<nav>
    <ul class="flex items-center gap-2">
        <li >
            <a href="{{ route('posts.index') }}"
                class="{{ request()->routeIs('posts.*') ? 'bg-moss text-forest' : 'text-fog hover:text-moss' }} tag text-xs font-semibold uppercase px-3 py-1.5 transition-colors duration-200">
                Blog
            </a>
        </li>
        <li>
            <a href="{{ route('products.index') }}"
                class="{{ request()->routeIs('products.*') ? 'bg-moss text-forest' : 'text-fog hover:text-moss' }} tag text-xs font-semibold uppercase px-3 py-1.5 transition-colors duration-200">
                Produits
            </a>
        </li>
        <li>
            <a href="{{ route('pages.about') }}"
                class="{{ request()->routeIs('pages.about') ? 'bg-moss text-forest' : 'text-fog hover:text-moss' }} tag text-xs font-semibold uppercase px-3 py-1.5 transition-colors duration-200">
                Qui je suis
            </a>
        </li>
        <li>
            <a href="{{ route('pages.contact') }}"
                class="{{ request()->routeIs('pages.contact') ? 'bg-moss text-forest' : 'text-fog hover:text-moss' }} tag text-xs font-semibold uppercase px-3 py-1.5 transition-colors duration-200">
                Contacts
            </a>
        </li>
    </ul>
</nav>
