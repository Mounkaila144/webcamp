@extends('layouts.admin')

@section('title', $candidate->full_name)
@section('page_title', $candidate->full_name)

@section('content')

@if (session('error'))
    <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
        {{ session('error') }}
    </div>
@endif

<div x-data="{ phoneVisible: false, showReject: false }" class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <div class="lg:col-span-1">
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            @if ($candidate->photo_path)
                <img src="{{ asset('storage/' . $candidate->photo_path) }}" alt="" class="h-64 w-full object-cover">
            @else
                <div class="flex h-64 w-full items-center justify-center bg-gray-100 text-3xl text-gray-400">—</div>
            @endif

            <dl class="space-y-2 p-4 text-sm">
                <div><dt class="text-xs uppercase text-gray-500">Slug</dt><dd class="font-mono">{{ $candidate->slug }}</dd></div>
                <div><dt class="text-xs uppercase text-gray-500">Email</dt><dd>{{ $candidate->email }}</dd></div>
                <div>
                    <dt class="text-xs uppercase text-gray-500">Téléphone</dt>
                    <dd>
                        <span x-show="!phoneVisible">+227 90 ** ** {{ substr($candidate->phone, -2) }}</span>
                        <span x-show="phoneVisible" x-cloak>{{ $candidate->phone }}</span>
                        <button type="button" class="ml-2 text-xs text-amber-700 hover:text-amber-800"
                                @click="if (!phoneVisible && confirm('Afficher le numéro en clair ?')) { phoneVisible = true }">
                            <span x-show="!phoneVisible">Afficher</span>
                            <span x-show="phoneVisible" x-cloak>Masquer</span>
                        </button>
                    </dd>
                </div>
                <div><dt class="text-xs uppercase text-gray-500">Université</dt><dd>{{ $candidate->university }}</dd></div>
                <div><dt class="text-xs uppercase text-gray-500">Niveau</dt><dd>{{ $candidate->study_level }}</dd></div>
                <div><dt class="text-xs uppercase text-gray-500">Statut</dt><dd>{{ $candidate->status }}</dd></div>
                <div><dt class="text-xs uppercase text-gray-500">Votes</dt><dd>{{ $candidate->votes_count }}</dd></div>
                <div><dt class="text-xs uppercase text-gray-500">Inscrit·e le</dt><dd>{{ $candidate->created_at->format('d/m/Y H:i') }}</dd></div>
                @if ($candidate->rejected_reason)
                    <div><dt class="text-xs uppercase text-gray-500">Motif rejet</dt><dd class="text-red-700">{{ $candidate->rejected_reason }}</dd></div>
                @endif
            </dl>

            <a href="{{ route('candidate.profile', $candidate->slug) }}" target="_blank"
               class="block border-t border-gray-200 px-4 py-2 text-center text-xs text-amber-700 hover:bg-gray-50">
                Voir le profil public →
            </a>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Modération</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.candidates.validate', $candidate) }}">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Valider {{ addslashes($candidate->full_name) }} ?')"
                            class="rounded-md bg-emerald-500 px-3 py-1.5 text-sm font-semibold text-white hover:bg-emerald-600">
                        Valider
                    </button>
                </form>

                <button type="button" @click="showReject = true"
                        class="rounded-md border border-red-300 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-50">
                    Rejeter
                </button>

                <form method="POST" action="{{ route('admin.candidates.request-photo', $candidate) }}">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Redemander une photo à {{ addslashes($candidate->full_name) }} ?')"
                            class="rounded-md border border-amber-300 px-3 py-1.5 text-sm font-semibold text-amber-800 hover:bg-amber-50">
                        Redemander photo
                    </button>
                </form>
            </div>

            <div x-show="showReject" x-cloak class="mt-4 rounded-md border border-red-200 bg-red-50 p-3">
                <form method="POST" action="{{ route('admin.candidates.reject', $candidate) }}">
                    @csrf
                    <label class="block text-xs font-medium text-red-900">Motif du rejet (visible dans la notification)</label>
                    <textarea name="reason" rows="3" required minlength="10" maxlength="500"
                              class="mt-1 w-full rounded-md border border-red-300 px-2 py-1 text-sm"></textarea>
                    @error('reason')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror

                    <div class="mt-2 flex gap-2">
                        <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-red-700">
                            Confirmer le rejet
                        </button>
                        <button type="button" @click="showReject = false" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-100">
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-4 rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Historique de votes (50 derniers)</h2>
                <a href="{{ route('admin.audit.votes', ['candidate_id' => $candidate->id]) }}" class="text-xs text-amber-700 hover:text-amber-800">Voir tout →</a>
            </div>

            @if ($candidate->votes->isEmpty())
                <p class="mt-3 text-sm text-gray-500">Aucun vote enregistré.</p>
            @else
                <table class="mt-3 min-w-full text-sm">
                    <thead class="text-xs uppercase text-gray-500">
                        <tr>
                            <th class="text-left">Quand</th>
                            <th class="text-left">Statut</th>
                            <th class="text-left">IP hash</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($candidate->votes as $vote)
                            <tr>
                                <td class="py-1 text-gray-700">{{ $vote->created_at->format('d/m H:i') }}</td>
                                <td class="py-1"><span class="text-xs">{{ $vote->status }}</span></td>
                                <td class="py-1 font-mono text-xs text-gray-500">{{ substr($vote->voter_ip, 0, 8) }}…</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

@endsection
