<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teeshop</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body>
@include('partials.bandeau')
@include('partials.navbar')

@if ($featured)
    <section class="hero">
        <div class="hero-contenu">
            <div class="hero-texte">
                <h1 class="hero-titre">Nouvelle tendance, nouveau vous</h1>
                <p class="hero-sous-titre">
                    Peau sensible ? Notre nouveau t-shirt 100% coton est fait pour vous.
                </p>
                <a href="{{ route('produit', $featured) }}" class="hero-btn">Voir le produit</a>
            </div>

            <a href="{{ route('produit', $featured) }}" class="hero-image">
                <img src="{{ asset($featured->image) }}" alt="{{ $featured->nom }}">
                <span class="hero-image-nom">{{ $featured->nom }}</span>
            </a>
        </div>
    </section>
@endif

    <main class="categories">
    @foreach ($categories as $category)
        @if ($category->products->isNotEmpty())
        <section class="categorie">
            <h2 class="categorie-titre">{{ $category->description }}</h2>

            <div class="categorie-ligne">
                <div class="articles">
                    @foreach ($category->products->take(3) as $product)
                        <a href="{{ route('produit', $product) }}" class="article">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->nom }}">
                            <p class="article-prix">{{ number_format($product->prix, 2, ',', ' ') }} €</p>
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('categorie', $category) }}" class="btn-voir-plus">Voir plus </a>
            </div>
        </section>
        @endif
    @endforeach
</main>
@include('partials.newsletter')
<footer class="footer">
    <div class="footer-contenu">
        <div class="footer-marque">
            <a href="{{ route('accueil') }}" class="footer-logo">Tee<span>Shop</span></a>
            <p class="footer-slogan">Nouvelle tendance, nouveau vous.</p>
        </div>

        <nav class="footer-colonne">
            <h3 class="footer-titre">Boutique</h3>
            <ul>
                @foreach ($categories as $category)
                    <li><a href="{{ route('categorie', $category) }}">{{ $category->description }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="footer-colonne">
            <h3 class="footer-titre">Contact</h3>
            <address class="footer-adresse">
                <a href="mailto:contact@teeshop.example">contact@teeshop.example</a>
                <span>12 rue des Tisserands</span>
                <span>1000 Bruxelles, Belgique</span>
            </address>
        </div>
    </div>

    <div class="footer-bas">
        @include('partials.footer-legal')
        <p>© {{ date('Y') }} TeeShop. Tous droits réservés.</p>
    </div>
</footer>
    @include('partials.cookie-banner')
</body>
</html>