@extends('layouts.public')

@section('title', 'Classement — WebCamp 2026')
@section('meta_description', 'Classement temps quasi-réel des candidats au WebCamp 2026.')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <h1 class="text-3xl font-bold text-gray-900">Classement</h1>
    <p class="mt-2 text-sm text-gray-700">
        Top {{ count($candidates) }} candidats validés.
        Mise à jour toutes les 30 secondes.
    </p>

    @if ($highlighted && $highlightedPosition && $highlightedPosition > count($candidates))
        <div class="mt-4 rounded-md border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
            Ta position : <strong>#{{ $highlightedPosition }}</strong> avec
            <strong>{{ $highlighted->votes_count }} votes</strong>. Continue à partager ton profil pour entrer dans le top.
        </div>
    @endif

    @if ($candidates->isEmpty())
        <div class="mt-6 rounded-md border border-gray-200 bg-gray-50 p-6 text-center text-gray-600">
            Le classement sera disponible dès les premières validations.
        </div>
    @else
        <ol class="mt-6 space-y-2">
            @foreach ($candidates as $rank => $candidate)
                @php
                    $rankNum = $rank + 1;
                    $isHighlighted = $highlighted && $highlighted->id === $candidate->id;
                @endphp
                <li class="flex items-center justify-between rounded-md border px-4 py-3 shadow-sm
                           {{ $isHighlighted ? 'border-amber-400 bg-amber-50' : 'border-gray-200 bg-white' }}">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold
                                     {{ $rankNum <= 3 ? 'bg-amber-400 text-gray-900' : 'bg-gray-100 text-gray-700' }}">
                            {{ $rankNum }}
                        </span>
                        <a href="{{ route('candidate.profile', $candidate->slug) }}" class="font-medium text-gray-900 hover:text-amber-700">
                            {{ $candidate->full_name }}
                        </a>
                        <span class="hidden text-xs text-gray-500 sm:inline">{{ $candidate->university }}</span>
                    </div>
                    <span class="font-semibold text-gray-900">{{ $candidate->votes_count }} votes</span>
                </li>
            @endforeach
        </ol>
    @endif
</section>
@endsection
