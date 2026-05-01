@extends('layouts.public')

@section('title', 'Formations PTR Niger — WebCamp 2026')
@section('meta_description', 'Catalogue des formations PTR Niger : développement web, mobile, data, cybersécurité.')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <h1 class="text-3xl font-bold text-gray-900">Formations PTR Niger</h1>
    <p class="mt-3 text-gray-700">
        PTR Niger forme les talents du numérique nigérien. Les bons de formation
        gagnés au WebCamp 2026 sont valables sur les programmes ci-dessous.
    </p>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Développement Web Full-Stack</h2>
            <p class="mt-2 text-sm text-gray-700">PHP / Laravel, Vue, base de données, déploiement. 12 semaines intensives.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Développement Mobile</h2>
            <p class="mt-2 text-sm text-gray-700">Flutter et React Native — applications Android/iOS. 8 semaines.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Data &amp; IA</h2>
            <p class="mt-2 text-sm text-gray-700">Python, pandas, machine learning, dataviz. 10 semaines.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Cybersécurité défensive</h2>
            <p class="mt-2 text-sm text-gray-700">Sécurité applicative, hardening, incident response. 6 semaines.</p>
        </div>
    </div>

    <p class="mt-8 rounded-md border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
        <strong>Liste indicative</strong> — le catalogue final sera communiqué par PTR Niger
        avant la remise des prix.
    </p>
</section>
@endsection
