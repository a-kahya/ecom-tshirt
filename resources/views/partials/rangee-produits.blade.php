{{-- Rangée de produits suggérés : attend $titre et $produits ; $montrerRayon (facultatif) ajoute Homme, Femme ou Enfant --}}
@if ($produits->isNotEmpty())
    <section class="rangee">
        <h2 class="rangee-titre">{{ $titre }}</h2>

        <div class="rangee-grille">
            @foreach ($produits as $suggestion)
                <a href="{{ route('produit', $suggestion) }}" class="article">
                    <span class="article-photo">
                        <img src="{{ asset($suggestion->image) }}" alt="{{ $suggestion->nom }}">
                    </span>
                    <p class="article-marque">{{ $suggestion->marque }}@if ($montrerRayon ?? false), {{ $suggestion->category->description }}@endif</p>
                    <p class="article-nom">{{ $suggestion->nom }}</p>
                    <p class="article-prix">{{ number_format($suggestion->prix, 2, ',', ' ') }} €</p>
                </a>
            @endforeach
        </div>
    </section>
@endif
