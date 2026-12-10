<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier – TeeShop</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="legal-page">

    @include('partials.header')

    @php($nombre = $lignes->sum('quantite'))

    <section class="panier-bandeau">
        <h1>Mon panier</h1>
        @if ($nombre > 0)
            <p>{{ $nombre }} {{ $nombre > 1 ? 'articles prêts' : 'article prêt' }} à être portés</p>
        @else
            <p>Votre prochaine tenue vous attend</p>
        @endif
    </section>

    <main class="panier">
        @if (session('ajout'))
            <p class="panier-message" role="status">{{ session('ajout') }}</p>
        @endif

        @if ($lignes->isEmpty())
            <div class="panier-vide">
                <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 7a2 2 0 1 1 2-2c0 1.2-2 1.4-2 3v1l9 6.5a1.4 1.4 0 0 1-.8 2.5H3.8a1.4 1.4 0 0 1-.8-2.5L12 9"></path>
                </svg>
                <h2>Votre panier est vide.</h2>
                <p>Il ne reste plus qu'à trouver la pièce qui vous va.</p>
                <div class="panier-raccourcis">
                    @foreach ($categories as $category)
                        <a href="{{ route('categorie', $category) }}">{{ $category->description }}</a>
                    @endforeach
                </div>
            </div>
        @else
            <ul class="panier-cartes">
                @foreach ($lignes as $ligne)
                    <li class="panier-carte">
                        <a href="{{ route('produit', $ligne['product']) }}" class="panier-photo">
                            <img src="{{ asset($ligne['product']->image) }}" alt="{{ $ligne['product']->nom }}">
                            <span class="panier-pastille" aria-hidden="true">×{{ $ligne['quantite'] }}</span>
                        </a>

                        <div class="panier-infos">
                            <p class="panier-marque">{{ $ligne['product']->marque }}, {{ $ligne['product']->category->description }}</p>
                            <a href="{{ route('produit', $ligne['product']) }}" class="panier-nom">{{ $ligne['product']->nom }}</a>

                            <dl class="panier-chiffres">
                                <div class="panier-chiffre-quantite">
                                    <dt>Quantité</dt>
                                    <dd>
                                        <form method="POST" action="{{ route('panier.quantite', $ligne['product']) }}" class="panier-compteur">
                                            @csrf
                                            @method('PATCH')

                                            @if ($ligne['quantite'] > 1)
                                                <button type="submit" name="operation" value="moins" aria-label="Retirer un exemplaire de {{ $ligne['product']->nom }}">−</button>
                                            @else
                                                <button type="submit" name="operation" value="moins" aria-label="Supprimer {{ $ligne['product']->nom }} du panier">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"></path>
                                                    </svg>
                                                </button>
                                            @endif

                                            <span>{{ $ligne['quantite'] }}</span>

                                            <button type="submit" name="operation" value="plus" aria-label="Ajouter un exemplaire de {{ $ligne['product']->nom }}">+</button>
                                        </form>
                                    </dd>
                                </div>
                                <div><dt>Prix unitaire</dt><dd>{{ number_format($ligne['product']->prix, 2, ',', ' ') }} €</dd></div>
                                <div class="panier-chiffre-total"><dt>Prix total</dt><dd>{{ number_format($ligne['total'], 2, ',', ' ') }} €</dd></div>
                            </dl>
                        </div>
                    </li>
                @endforeach
            </ul>

            <section class="panier-ticket" aria-label="Total du panier">
                <p class="panier-ticket-titre">Tee<span>Shop</span>, votre ticket</p>

                @foreach ($lignes as $ligne)
                    <p class="panier-ticket-ligne">
                        <span>{{ $ligne['quantite'] }} × {{ $ligne['product']->nom }}</span>
                        <span class="panier-points"></span>
                        <span>{{ number_format($ligne['total'], 2, ',', ' ') }} €</span>
                    </p>
                @endforeach

                <p class="panier-ticket-total">
                    <span>Total du panier</span>
                    <strong id="total-a-payer" data-total="{{ $total }}">{{ number_format($total, 2, ',', ' ') }} €</strong>
                </p>

                {{-- Livraison (US11) et paiement (US10) --}}
                <form method="POST" action="{{ route('paiement') }}" class="panier-paiement">
                    @csrf

                    <label for="livraison">Livraison</label>
                    <select name="livraison" id="livraison" required>
                        <option value="" data-prix="0">Choisir un livreur</option>
                        @foreach ($livreurs as $code => $livreur)
                            <option value="{{ $code }}" data-prix="{{ $livreur['prix'] }}">
                                {{ $livreur['nom'] }} ({{ number_format($livreur['prix'], 2, ',', ' ') }} €)
                            </option>
                        @endforeach
                    </select>

                    <fieldset>
                        <legend>Moyen de paiement</legend>
                        @foreach ($paiements as $code => $nom)
                            <label>
                                <input type="radio" name="paiement" value="{{ $code }}" required> {{ $nom }}
                            </label>
                        @endforeach
                    </fieldset>

                    @if ($errors->any())
                        <p role="alert">{{ $errors->first() }}</p>
                    @endif

                    <button type="submit">Payer</button>
                </form>

                <script>
                    document.getElementById('livraison').addEventListener('change', function () {
                        const affichage = document.getElementById('total-a-payer');
                        const total = Number(affichage.dataset.total) + Number(this.selectedOptions[0].dataset.prix);
                        affichage.textContent = total.toFixed(2).replace('.', ',') + ' €';
                    });
                </script>

                @guest
                    <p class="panier-invite">
                        Déjà membre ? <a href="{{ route('connexion') }}">Se connecter</a>
                        ou <a href="{{ route('inscription') }}">créer un compte</a>
                    </p>
                @endguest
            </section>
        @endif

        @include('partials.rangee-produits', ['titre' => 'Vous aimerez aussi', 'produits' => $suggestions, 'montrerRayon' => true])
    </main>

    @include('partials.footer')

    @include('partials.cookie-banner')
</body>
</html>