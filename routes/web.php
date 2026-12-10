<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\ProfilController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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


// Panier
Route::get('/panier', function () {
    return view('panier');
})->name('panier');


// Détail d'un produit (US3)
Route::get('/produit/{product}', function (Product $product) {
    return view('produit', [
        'product' => $product->load('category'),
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