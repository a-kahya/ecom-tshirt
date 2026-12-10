<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Validator;

$livreurs = [
    'bpost'   => ['nom' => 'Bpost', 'prix' => 5.50],
    'mondial' => ['nom' => 'Mondial Relay', 'prix' => 4.50],
    'dpd'     => ['nom' => 'DPD', 'prix' => 6.90],
];

$paiements = [
    'paypal'    => 'PayPal',
    'credit'    => 'Carte de crédit',
    'debit'     => 'Carte de débit',
    'virement'  => 'Virement bancaire',
    'paysafe'   => 'Paysafecard',
];

// Page d'accueil (US1)
Route::get('/', function () {
    $categories = Category::with('products')->get();
    $featured = Product::where('category_id', 1)
        ->orderBy('id')
        ->first();

    return view('accueil', compact('categories', 'featured'));
})->name('accueil');


// Liste des produits d'une catégorie (US2)
Route::get(
    '/categorie/{category}',
    [CategoryProductController::class, 'index']
)->name('categorie');


// Panier (US8) : gardé en session (accessible aux visiteurs) sous la forme [id du produit => quantité]
Route::get('/panier', function () use ($livreurs, $paiements) {
    $quantites = session('panier', []);

    $lignes = Product::with('category')->whereIn('id', array_keys($quantites))->get()
        ->map(fn (Product $product) => [
            'product' => $product,
            'quantite' => $quantites[$product->id],
            'total' => $product->prix * $quantites[$product->id],
        ]);

    // Suggestions : produits des mêmes rayons que le panier, en alternant les rayons, sans ceux déjà choisis
    $suggestions = Product::whereIn('category_id', $lignes->pluck('product.category_id')->unique())
        ->whereNotIn('id', array_keys($quantites))
        ->orderBy('id')
        ->get()
        ->groupBy('category_id')
        ->flatMap(fn ($rayon) => $rayon->values()->map(fn ($produit, $rang) => compact('rang', 'produit')))
        ->sortBy('rang')
        ->pluck('produit')
        ->take(4);

    return view('panier', [
        'lignes' => $lignes,
        'total' => $lignes->sum('total'),
        'suggestions' => $suggestions,
        'categories' => Category::all(),
        'livreurs' => $livreurs,
        'paiements' => $paiements,
    ]);
})->name('panier');

// Panier : ajouter ou retirer un exemplaire d'un produit déjà présent ; à zéro, il sort du panier
Route::patch('/panier/{product}', function (Request $request, Product $product) {
    $panier = session('panier', []);

    if (isset($panier[$product->id])) {
        $panier[$product->id] += $request->input('operation') === 'plus' ? 1 : -1;

        if ($panier[$product->id] < 1) {
            unset($panier[$product->id]);
        }

        session(['panier' => $panier]);
    }

    return redirect()->route('panier');
})->name('panier.quantite');

// Ajout au panier (US9) : depuis la fiche produit ; s'il y est déjà, sa quantité augmente de 1
Route::post('/panier/{product}', function (Product $product) {
    $panier = session('panier', []);
    $panier[$product->id] = ($panier[$product->id] ?? 0) + 1;
    session(['panier' => $panier]);

    return redirect()->route('panier')->with('ajout', $product->nom . ' a été ajouté à votre panier.');
})->name('panier.ajouter');


// Détail d'un produit (US3)
Route::get('/produit/{product}', function (Product $product) {
    return view('produit', [
        'product' => $product->load('category'),
        'similaires' => Product::where('category_id', $product->category_id)
            ->whereKeyNot($product->id)->take(4)->get(),
        'categories' => Category::all(),
    ]);
})->name('produit');

// Obligations légales : RGPD, CGV, cookies
Route::controller(App\Http\Controllers\LegalController::class)->group(function () {
    Route::get('/confidentialite', 'confidentialite')->name('legal.confidentialite');
    Route::get('/conditions-generales-de-vente', 'cgv')->name('legal.cgv');
    Route::get('/cookies', 'cookies')->name('legal.cookies');
});


// Connexion (US4) et déconnexion (US7)
Route::controller(App\Http\Controllers\AuthController::class)->group(function () {
    Route::get('/connexion', 'showLogin')->name('connexion');
    Route::post('/connexion', 'login')->name('connexion.envoyer');

    // Déconnexion : en POST (et pas en GET) pour qu'un lien extérieur ne puisse pas déconnecter l'utilisateur
    Route::post('/deconnexion', 'logout')->name('deconnexion');
});


// Inscription (US5)
Route::controller(App\Http\Controllers\InscriptionController::class)->group(function () {
    Route::get('/inscription', 'show')->name('inscription');
    Route::post('/inscription', 'store')->name('inscription.envoyer');
});

// Profil (US6) : réservé aux membres connectés, grâce au middleware "auth"
Route::middleware('auth')
    ->controller(App\Http\Controllers\ProfilController::class)
    ->group(function () {
        Route::get('/profil', 'show')->name('profil');
        // PUT = mise à jour d'une ressource existante (le formulaire l'envoie avec @method('PUT'))
        Route::put('/profil', 'update')->name('profil.envoyer');
    });

    // Inscription à la newsletter (formulaire de l'accueil)
Route::post('/newsletter', function (Request $request) {
    // Validation manuelle pour renvoyer les erreurs dans un "sac" nommé "newsletter"
    $validateur = Validator::make($request->all(), [
        'newsletter_email' => ['required', 'email'],
        'newsletter_consentement' => ['accepted'],   // la case doit être cochée
    ], [
        'newsletter_email.required' => "L'adresse e-mail est obligatoire.",
        'newsletter_email.email' => "L'adresse e-mail n'est pas valide.",
        'newsletter_consentement.accepted' => 'Veuillez accepter la politique de confidentialité.',
    ]);

    // En cas d'erreur : retour sur l'accueil, au niveau de la section newsletter, avec la saisie conservée
    if ($validateur->fails()) {
        return redirect(route('accueil') . '#newsletter')
            ->withErrors($validateur, 'newsletter')
            ->withInput();
    }

    // Succès (l'adresse n'est pas encore enregistrée : voir la remarque ci-dessous)
    return redirect(route('accueil') . '#newsletter')
        ->with('newsletter_succes', 'Merci ! Votre inscription a bien été prise en compte.');
})->name('newsletter.envoyer');

// Paiement (US10) et livraison (US11)
Route::post('/paiement', function (Request $request) use ($livreurs, $paiements) {
    $choix = $request->validate([
        'livraison' => 'required|in:' . implode(',', array_keys($livreurs)),
        'paiement' => 'required|in:' . implode(',', array_keys($paiements)),
    ]);

    $panier = session('panier', []);

    if (empty($panier)) {
        return redirect()->route('panier');
    }

    // Total recalculé côté serveur
    $total = Product::whereIn('id', array_keys($panier))->get()
        ->sum(fn (Product $product) => $product->prix * $panier[$product->id]);

    $total += $livreurs[$choix['livraison']]['prix'];

    // Paiement fictif : tous les moyens mènent à la Sandbox PayPal
    return redirect()->away('https://www.sandbox.paypal.com/cgi-bin/webscr?' . http_build_query([
        'cmd' => '_xclick',
        'business' => 'sb-upx1554500324@business.example.com',
        'item_name' => 'Commande TeeShop',
        'amount' => number_format($total, 2, '.', ''),
        'currency_code' => 'EUR',
        'no_shipping' => 1,
    ]));
})->name('paiement');