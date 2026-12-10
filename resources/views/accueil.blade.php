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
@include('partials.header')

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
                            <span class="article-photo">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->nom }}">
                            </span>
                            <p class="article-marque">{{ $product->marque }}</p>
                            <p class="article-nom">{{ $product->nom }}</p>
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
    @include('partials.footer')
    @include('partials.cookie-banner')
</body>
</html>