@extends('layouts.public')

@section('title', 'Politique de confidentialité — WebCamp 2026')
@section('meta_description', 'Comment WebCamp 2026 / PTR Niger traite vos données personnelles.')

@section('content')
<section class="prose mx-auto max-w-3xl px-4 py-10 text-gray-800 sm:px-6">
    <h1 class="text-3xl font-bold text-gray-900">Politique de confidentialité</h1>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">1. Responsable de traitement</h2>
    <p>PTR Niger, Niamey, République du Niger. Contact : <a class="text-amber-700 underline" href="tel:+22770212112">+227 70 21 21 12</a>.</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">2. Données collectées</h2>
    <ul class="list-disc pl-6">
        <li>Nom, prénom, email, téléphone (mobile Niger).</li>
        <li>Université / école et niveau d'étude.</li>
        <li>Photo de portrait fournie par le candidat·e.</li>
        <li>Adresse IP <strong>hashée</strong> (SHA-256 + clé secrète) pour le contrôle anti-fraude.</li>
        <li>Empreinte navigateur agrégée et hashée — non identifiante seule.</li>
    </ul>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">3. Finalités</h2>
    <ul class="list-disc pl-6">
        <li>Gestion du concours : inscription, vote, classement.</li>
        <li>Communication avec les participant·e·s par WhatsApp.</li>
        <li>Détection et prévention des fraudes.</li>
        <li>Statistiques anonymisées pour PTR Niger après l'événement.</li>
    </ul>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">4. Durée de conservation</h2>
    <p>Les données nominatives sont conservées 12 mois après l'événement, puis anonymisées
        ou supprimées. Les logs d'audit sont conservés 12 mois pour traçabilité légale.</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">5. Vos droits</h2>
    <p>Vous disposez d'un droit d'accès, de rectification, d'opposition et de suppression
        de vos données. Pour les exercer, contactez PTR Niger au
        <a class="text-amber-700 underline" href="tel:+22770212112">+227 70 21 21 12</a>.</p>

    <h2 class="mt-6 text-xl font-semibold text-gray-900">6. Cookies</h2>
    <p>WebCamp 2026 n'utilise <strong>aucun cookie de tracking publicitaire</strong>.
        Seuls les cookies de session strictement nécessaires sont utilisés.</p>
</section>
@endsection
