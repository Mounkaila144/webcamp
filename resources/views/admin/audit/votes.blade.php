@extends('layouts.admin')

@section('title', 'Audit votes')
@section('page_title', 'Audit votes')

@section('content')

<form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-4">
    <div>
        <label class="block text-xs font-medium text-gray-700">Statut</label>
        <select name="status" class="mt-1 w-full rounded-md border-gray-300 text-sm">
            @foreach (['all', 'valid', 'duplicate', 'rejected', 'removed'] as $s)
                <option value="{{ $s }}" @selected($filters['status'] === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-700">Date</label>
        <input type="date" name="date" value="{{ $filters['date'] }}" class="mt-1 w-full rounded-md border-gray-300 text-sm">
    </div>
    <div class="sm:col-span-2 flex items-end gap-2">
        <button type="submit" class="rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-amber-500">Filtrer</button>
        <a href="{{ route('admin.audit.votes') }}" class="text-sm text-gray-600 hover:text-gray-900">Réinitialiser</a>
    </div>
</form>

<div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-3 py-2 text-left">Quand</th>
                <th class="px-3 py-2 text-left">Candidat</th>
                <th class="px-3 py-2 text-left">Statut</th>
                <th class="px-3 py-2 text-left">IP hash</th>
                <th class="px-3 py-2 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($votes as $vote)
                <tr>
                    <td class="px-3 py-2 text-gray-700">{{ $vote->created_at->format('d/m H:i') }}</td>
                    <td class="px-3 py-2">
                        @if ($vote->candidate)
                            <a href="{{ route('admin.candidates.show', $vote->candidate) }}" class="text-amber-700 hover:text-amber-800">
                                {{ $vote->candidate->full_name }}
                            </a>
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <span class="text-xs">{{ $vote->status }}</span>
                        @if ($vote->removal_reason)
                            <p class="text-xs text-gray-500">{{ $vote->removal_reason }}</p>
                        @endif
                    </td>
                    <td class="px-3 py-2 font-mono text-xs text-gray-500">{{ substr($vote->voter_ip, 0, 12) }}…</td>
                    <td class="px-3 py-2 text-right">
                        @if ($vote->status === \App\Models\Vote::STATUS_REMOVED)
                            <form method="POST" action="{{ route('admin.audit.votes.restore', $vote) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-emerald-700 hover:text-emerald-800">Restaurer</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.audit.votes.remove', $vote) }}" class="inline"
                                  onsubmit="this.querySelector('input[name=reason]').value = prompt('Motif de la suppression (5-200 caractères) :') || ''; return this.querySelector('input[name=reason]').value.length >= 5;">
                                @csrf
                                <input type="hidden" name="reason" value="">
                                <button type="submit" class="text-xs text-red-700 hover:text-red-800">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-3 py-6 text-center text-sm text-gray-500">Aucun vote pour ce filtre.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $votes->links() }}</div>

@endsection
