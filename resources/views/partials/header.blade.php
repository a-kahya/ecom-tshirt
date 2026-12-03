{{-- Menu commun à toutes les pages --}}
@php($nbPanier = array_sum(session('panier', [])))

<header class="navbar">
    <a href="{{ route('accueil') }}" class="logo">Tee<span>Shop</span></a>

    <nav class="nav-principale">
        <ul class="nav-links">
            @foreach ($categories as $cat)
                <li><a href="{{ route('categorie', $cat) }}">{{ $cat->description }}</a></li>
            @endforeach
        </ul>

        <ul class="nav-links nav-membre">
            @include('partials.compte')
            <li>
                <a href="{{ route('panier') }}" class="cart">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
                    </svg>
                    Panier
                    @if ($nbPanier > 0)
                        <span class="cart-compteur">{{ $nbPanier }}</span>
                    @endif
                </a>
            </li>
        </ul>
    </nav>
</header>
