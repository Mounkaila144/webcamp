@extends('layouts.public')

@section('title', 'Inscription confirmée — WebCamp 2026')
@section('meta_description', 'Ton inscription au WebCamp 2026 est confirmée. Voici ton profil partageable.')

@section('content')
<section class="mx-auto max-w-2xl px-4 py-10 sm:px-6 sm:py-14">
    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-6 text-emerald-900">
        <h1 class="text-2xl font-bold">Inscription enregistrée 🎉</h1>
        <p class="mt-2">
            Merci <strong>{{ $candidate->first_name }}</strong> ! Ton profil est en attente de validation par
            notre équipe (sous 12h). Tu recevras un message WhatsApp dès qu'il est validé.
        </p>
    </div>

    <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Ton profil partageable</h2>
        <p class="mt-2 text-sm text-gray-700">
            Voici l'URL à partager avec tes amis pour qu'ils votent pour toi :
        </p>

        <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-center">
            <input type="text" readonly value="{{ $candidate->profile_url }}"
                   id="profile-url"
                   class="block w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 font-mono text-sm">
            <button type="button"
                    onclick="navigator.clipboard.writeText(document.getElementById('profile-url').value)"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                Copier
            </button>
        </div>

        @include('partials.share_buttons', ['url' => $candidate->profile_url, 'text' => 'Vote pour moi au WebCamp 2026 !'])
    </div>

    <div class="mt-6 text-sm text-gray-600">
        <p>
            Tu peux aussi <a href="{{ route('candidate.profile', $candidate->slug) }}" class="text-amber-700 underline">consulter ton profil public</a>.
        </p>
        <p class="mt-1">
            Numéro de support PTR Niger :
            <a href="tel:+22770212112" class="text-amber-700 underline">+227 70 21 21 12</a>.
        </p>
    </div>
</section>
@endsection
