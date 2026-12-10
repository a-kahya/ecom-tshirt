
<header class="navbar">
    <a href="{{ route('accueil') }}" class="logo">Tee<span>Shop</span></a>

    {{-- Case cachée : son état (cochée / non cochée) ouvre ou ferme le menu, sans JavaScript --}}
    <input type="checkbox" id="menu-toggle" class="menu-toggle">

    {{-- Bouton burger : cliquer sur ce label coche ou décoche la case ci-dessus --}}
    <label for="menu-toggle" class="menu-burger" aria-label="Ouvrir ou fermer le menu">
        <span></span>
        <span></span>
        <span></span>
    </label>

    <nav class="nav-principale">
        <ul class="nav-links">
            {{-- Une catégorie par lien --}}
            @foreach ($categories as $category)
                <li><a href="{{ route('categorie', $category) }}">{{ $category->description }}</a></li>
            @endforeach

            {{-- Connexion / profil / déconnexion --}}
            @include('partials.compte')

            <li>
                <a href="{{ route('panier') }}" class="cart">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
                    </svg>
                    Panier
                </a>
            </li>
        </ul>
    </nav>
</header>