<nav>
    <ul class="flex items-center gap-2">
        <li>
            <a href="{{ route('posts.index') }}"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Blog
            </a>
        </li>
        <li>
            <a href="{{ route('products.index') }}"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Produits
            </a>
        </li>
        <li>
            <a href="{{ route('pages.about') }}"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Qui je suis
            </a>
        </li>
        <li>
            <a href="{{ route('pages.contact') }}"
                class="tag text-xs font-semibold uppercase px-3 py-1.5 text-fog hover:text-moss transition-colors duration-200">
                Contacts
            </a>
        </li>
    </ul>
</nav>
