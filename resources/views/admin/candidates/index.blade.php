@extends('layouts.admin')

@section('title', 'Candidats')
@section('page_title', 'Candidats')

@section('content')

<form method="GET" action="{{ route('admin.candidates.index') }}" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-5">
    <div>
        <label class="block text-xs font-medium text-gray-700">Statut</label>
        <select name="status" class="mt-1 w-full rounded-md border-gray-300 text-sm">
            @foreach (['all' => 'Tous', 'pending' => 'En attente', 'validated' => 'Validés', 'rejected' => 'Rejetés'] as $value => $label)
                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-700">Université</label>
        <select name="university" class="mt-1 w-full rounded-md border-gray-300 text-sm">
            <option value="">Toutes</option>
            @foreach ($universities as $uni)
                <option value="{{ $uni }}" @selected($filters['university'] === $uni)>{{ $uni }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-medium text-gray-700">Recherche</label>
        <input type="text" name="q" value="{{ $filters['search'] }}" placeholder="Nom, email, téléphone…"
               class="mt-1 w-full rounded-md border-gray-300 text-sm">
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-700">Tri</label>
        <select name="sort" class="mt-1 w-full rounded-md border-gray-300 text-sm">
            <option value="latest" @selected($filters['sort'] === 'latest')>Récents</option>
            <option value="votes" @selected($filters['sort'] === 'votes')>Plus de votes</option>
            <option value="university" @selected($filters['sort'] === 'university')>Par université</option>
        </select>
    </div>

    <div class="sm:col-span-5">
        <button type="submit" class="rounded-md bg-amber-400 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-amber-500">
            Filtrer
        </button>
        <a href="{{ route('admin.candidates.index') }}" class="ml-2 text-sm text-gray-600 hover:text-gray-900">Réinitialiser</a>
    </div>
</form>

<form method="POST" action="{{ route('admin.candidates.bulk-validate') }}" x-data="{ count: 0 }">
    @csrf

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left">
                        <input type="checkbox"
                               @click="$root.querySelectorAll('input[name=&quot;candidate_ids[]&quot;]').forEach(el => { el.checked = $event.target.checked }); count = $event.target.checked ? $root.querySelectorAll('input[name=&quot;candidate_ids[]&quot;]').length : 0">
                    </th>
                    <th class="px-3 py-2 text-left">Candidat</th>
                    <th class="px-3 py-2 text-left">Université</th>
                    <th class="px-3 py-2 text-left">Statut</th>
                    <th class="px-3 py-2 text-right">Votes</th>
                    <th class="px-3 py-2 text-left">Inscrit·e le</th>
                    <th class="px-3 py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($candidates as $candidate)
                    <tr class="{{ $candidate->status === 'pending' ? 'bg-amber-50/40' : '' }}">
                        <td class="px-3 py-2">
                            @if ($candidate->status === 'pending')
                                <input type="checkbox" name="candidate_ids[]" value="{{ $candidate->id }}"
                                       @click="count = $root.querySelectorAll('input[name=&quot;candidate_ids[]&quot;]:checked').length">
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <a href="{{ route('admin.candidates.show', $candidate) }}" class="font-medium text-gray-900 hover:text-amber-700">
                                {{ $candidate->full_name }}
                            </a>
                            <div class="text-xs text-gray-500">{{ $candidate->email }}</div>
                        </td>
                        <td class="px-3 py-2 text-gray-700">{{ $candidate->university }}</td>
                        <td class="px-3 py-2">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold
                                {{ ['pending' => 'bg-amber-100 text-amber-900', 'validated' => 'bg-emerald-100 text-emerald-900', 'rejected' => 'bg-red-100 text-red-900'][$candidate->status] }}">
                                {{ $candidate->status }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-right text-gray-900">{{ $candidate->votes_count }}</td>
                        <td class="px-3 py-2 text-xs text-gray-500">{{ $candidate->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2 text-right">
                            <a href="{{ route('admin.candidates.show', $candidate) }}" class="text-xs text-amber-700 hover:text-amber-800">Détail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-3 py-6 text-center text-sm text-gray-500">Aucun candidat ne correspond aux filtres.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 flex items-center justify-between">
        <button type="submit" :disabled="count === 0"
                class="rounded-md bg-emerald-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-600 disabled:opacity-50">
            Valider la sélection (<span x-text="count">0</span>)
        </button>

        <div>{{ $candidates->links() }}</div>
    </div>
</form>

@endsection
