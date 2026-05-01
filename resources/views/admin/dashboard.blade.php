@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('page_title', 'Tableau de bord')

@section('content')

@if ($whatsappStatus === 'down')
    <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
        ⚠️ Le service WhatsApp est actuellement <strong>indisponible</strong>. Les notifications sont en file d'attente.
    </div>
@endif

<div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wider text-gray-500">Candidats inscrits</p>
        <p class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['candidates_total'] }}</p>
        <p class="text-xs text-gray-500">{{ $stats['candidates_validated'] }} validés</p>
    </div>

    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wider text-amber-900">À valider</p>
        <p class="mt-1 text-2xl font-bold text-amber-900">{{ $stats['candidates_pending'] }}</p>
        <a href="{{ route('admin.candidates.index', ['status' => 'pending']) }}" class="text-xs text-amber-700 underline">Voir la liste →</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wider text-gray-500">Votes aujourd'hui</p>
        <p class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['votes_today'] }}</p>
        <p class="text-xs text-gray-500">Hier : {{ $stats['votes_yesterday'] }}</p>
    </div>

    <div class="rounded-lg border {{ $stats['failed_jobs'] > 0 ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }} p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wider {{ $stats['failed_jobs'] > 0 ? 'text-red-900' : 'text-gray-500' }}">Failed jobs</p>
        <p class="mt-1 text-2xl font-bold {{ $stats['failed_jobs'] > 0 ? 'text-red-900' : 'text-gray-900' }}">{{ $stats['failed_jobs'] }}</p>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Top 5 candidats</h2>
            <a href="{{ route('ranking') }}" target="_blank" class="text-xs text-amber-700 hover:text-amber-800">Classement public →</a>
        </div>

        @if ($top->isEmpty())
            <p class="mt-3 text-sm text-gray-500">Pas encore de candidat validé.</p>
        @else
            <ol class="mt-3 space-y-2">
                @foreach ($top as $rank => $c)
                    <li class="flex items-center justify-between text-sm">
                        <span><strong>#{{ $rank + 1 }}</strong> {{ $c->full_name }} <span class="text-xs text-gray-500">{{ $c->university }}</span></span>
                        <span class="font-semibold text-gray-900">{{ $c->votes_count }}</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="text-base font-semibold text-gray-900">Inscriptions — 7 derniers jours</h2>
        <div class="mt-3 flex h-32 items-end gap-1">
            @php $max = max(1, max(array_column($registrationsByDay, 'count'))); @endphp
            @foreach ($registrationsByDay as $day)
                <div class="flex flex-1 flex-col items-center gap-1">
                    <div class="w-full rounded-t bg-amber-300" style="height: {{ ($day['count'] / $max) * 100 }}%"></div>
                    <span class="text-xs text-gray-500">{{ \Illuminate\Support\Carbon::parse($day['date'])->format('d/m') }}</span>
                    <span class="text-xs font-semibold text-gray-700">{{ $day['count'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-6 flex items-center gap-3 rounded-md border border-gray-200 bg-white p-4 shadow-sm">
    <div class="flex-1">
        <p class="text-sm font-semibold text-gray-900">Inscriptions {{ $registrationsOpen ? 'ouvertes' : 'fermées' }}</p>
        <p class="text-xs text-gray-500">Bascule rapide pour ouvrir/fermer le formulaire d'inscription public.</p>
    </div>
    <form method="POST" action="{{ route('admin.dashboard.toggle-registrations') }}">
        @csrf
        <button type="submit"
                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
            {{ $registrationsOpen ? 'Fermer' : 'Rouvrir' }}
        </button>
    </form>
</div>

@endsection
