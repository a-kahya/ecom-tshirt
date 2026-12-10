
{{-- id="newsletter" : permet de revenir directement sur cette section après l'envoi du formulaire --}}
<section class="newsletter" id="newsletter">
    <div class="newsletter-contenu">
        <h2 class="newsletter-titre">Restez informé</h2>
        <p class="newsletter-texte">
            Recevez nos nouveautés et nos offres en avant-première.
        </p>

        {{-- Message de succès, envoyé par la route avec ->with('newsletter_succes', ...) --}}
        @if (session('newsletter_succes'))
            <p class="newsletter-succes" role="status">{{ session('newsletter_succes') }}</p>
        @endif

        <form method="POST" action="{{ route('newsletter.envoyer') }}" class="newsletter-form" novalidate>
            {{-- @csrf : jeton de sécurité obligatoire pour tout formulaire POST --}}
            @csrf

            <div class="newsletter-ligne">
                {{-- Libellé masqué visuellement mais lu par les lecteurs d'écran (classe sr-only de Tailwind) --}}
                <label for="newsletter_email" class="sr-only">Adresse e-mail</label>
                <input type="email" id="newsletter_email" name="newsletter_email"
                       value="{{ old('newsletter_email') }}"
                       placeholder="Votre adresse e-mail" autocomplete="email">
                <button type="submit" class="newsletter-btn">S'inscrire</button>
            </div>

            {{-- Consentement : obligatoire pour respecter le RGPD --}}
            <label class="newsletter-consentement">
                <input type="checkbox" name="newsletter_consentement" value="1"
                       {{ old('newsletter_consentement') ? 'checked' : '' }}>
                <span>
                    J'accepte de recevoir la newsletter. Mes données sont traitées selon la
                    <a href="{{ route('legal.confidentialite') }}">politique de confidentialité</a>.
                </span>
            </label>

            {{-- Erreurs : on utilise le "sac" d'erreurs nommé "newsletter" pour ne pas les mélanger avec d'autres formulaires --}}
            @if ($errors->newsletter->any())
                <p class="newsletter-erreur" role="alert">
                    {{ $errors->newsletter->first('newsletter_email') ?: $errors->newsletter->first('newsletter_consentement') }}
                </p>
            @endif
        </form>
    </div>
</section>