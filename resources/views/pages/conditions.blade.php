@extends('layouts.public')

@section('title', 'Conditions de participation — WebCamp 2026')
@section('meta_description', 'Règlement officiel du concours WebCamp 2026 organisé par PTR Niger.')

@section('content')
<section class="prose mx-auto max-w-3xl px-4 py-10 text-gray-800 sm:px-6">
    <h1 class="text-3xl font-bold text-gray-900">Conditions de participation</h1>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">1. Organisateur</h2>
    <p>WebCamp 2026 est organisé par <strong>PTR Niger</strong>, à Niamey, République du Niger.</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">2. Conditions d'éligibilité</h2>
    <ul class="list-disc pl-6">
        <li>Être étudiant·e inscrit·e dans une université ou école supérieure du Niger.</li>
        <li>Avoir 18 ans ou plus à la date d'inscription.</li>
        <li>Accepter les présentes conditions et la politique de confidentialité.</li>
        <li>Accorder à PTR Niger le droit d'utiliser sa photo dans le cadre du concours.</li>
    </ul>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">3. Déroulement</h2>
    <ol class="list-decimal pl-6">
        <li>Inscription en ligne sur webcamp.ptrniger.com avant la fenêtre de vote.</li>
        <li>Validation par l'équipe PTR Niger sous 12h.</li>
        <li>Phase de vote public — un vote par personne et par 24 heures par candidat.</li>
        <li>Concours physique le 9-10 mai 2026 à Niamey.</li>
    </ol>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">4. Prix</h2>
    <p>Les prix prennent la forme de <strong>bons de formation</strong> chez PTR Niger,
        auxquels s'ajoutent un ordinateur (1<sup>er</sup>) et un smartphone (2<sup>e</sup>).</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">5. Anti-fraude</h2>
    <p>Toute tentative de fraude (vote multiple, bots, utilisation de proxy massif, etc.)
        entraîne la disqualification du candidat·e concerné·e et le bannissement de l'IP.</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">6. Données personnelles</h2>
    <p>Voir la <a class="text-amber-700 underline" href="{{ url('/politique-confidentialite') }}">politique de confidentialité</a>.</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">7. Contact</h2>
    <p>Pour toute question : <a class="text-amber-700 underline" href="tel:+22770212112">+227 70 21 21 12</a>
        — WhatsApp : <a class="text-amber-700 underline" href="https://wa.me/22770212112">+227 70 21 21 12</a>.</p>
</section>
@endsection
