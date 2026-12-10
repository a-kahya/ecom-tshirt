<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre') – TeeShop</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="legal-page">

    @include('partials.header')

    <main class="legal">
        <h1 class="legal-titre">@yield('titre')</h1>
        <p class="legal-maj">Dernière mise à jour : {{ date('d/m/Y') }}</p>

        @yield('contenu')
    </main>

    @include('partials.footer')

    @include('partials.cookie-banner')
</body>
</html>
