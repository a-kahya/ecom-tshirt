{{-- Visuel affiché à côté des formulaires de connexion et d'inscription (grand écran) --}}
@php($vitrine = \App\Models\Product::orderBy('id')->first())

@if ($vitrine)
    <aside class="vitrine">
        <img src="{{ asset($vitrine->image) }}" alt="{{ $vitrine->nom }}">
        <p class="vitrine-slogan">Nouvelle tendance, nouveau vous.</p>
        <a href="{{ route('produit', $vitrine) }}">{{ $vitrine->nom }}</a>
    </aside>
@endif
