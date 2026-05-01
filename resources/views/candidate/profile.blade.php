@extends('layouts.public')

@section('title', $candidate->full_name . ' — WebCamp 2026')
@section('meta_description', 'Profil public de ' . $candidate->full_name . '. Vote pour ' . $candidate->first_name . ' au WebCamp 2026.')
@section('og_title', $candidate->full_name . ' — WebCamp 2026')
@section('og_description', 'Vote pour ' . $candidate->first_name . ' au WebCamp 2026.')
@if ($candidate->photo_path)
    @section('og_image', asset('storage/' . $candidate->photo_path))
@endif

@section('content')
<section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-3">
            <div class="bg-gray-100 sm:col-span-1">
                @if ($candidate->photo_path)
                    <img src="{{ asset('storage/' . $candidate->photo_path) }}"
                         alt="Photo de {{ $candidate->full_name }}"
                         class="h-64 w-full object-cover sm:h-full">
                @else
                    <div class="flex h-64 w-full items-center justify-center bg-gray-200 text-3xl font-bold text-gray-400 sm:h-full">
                        {{ strtoupper(substr($candidate->first_name, 0, 1) . substr($candidate->last_name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="p-5 sm:col-span-2">
                <h1 class="text-2xl font-bold text-gray-900">{{ $candidate->full_name }}</h1>
                <p class="mt-1 text-sm text-gray-700">{{ $candidate->university }} · {{ $candidate->study_level }}</p>

                <div class="mt-4 flex items-baseline gap-2"
                     x-data="voteCounter('{{ $candidate->slug }}', {{ $candidate->votes_count }})"
                     x-init="start()">
                    <span class="text-3xl font-extrabold text-amber-600 transition-all"
                          :class="bumping && 'scale-110'"
                          x-text="count">{{ $candidate->votes_count }}</span>
                    <span class="text-sm text-gray-600">votes</span>
                </div>

                @if ($candidate->status === \App\Models\Candidate::STATUS_PENDING)
                    <p class="mt-3 inline-flex rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-900">
                        Profil en attente de validation
                    </p>
                @elseif ($candidate->status === \App\Models\Candidate::STATUS_REJECTED)
                    <p class="mt-3 inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-900">
                        Profil non validé
                    </p>
                @else
                    <form method="POST" action="{{ route('vote.store', $candidate->slug) }}" class="mt-5">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-md bg-amber-400 px-5 py-3 text-base font-semibold text-gray-900 shadow-sm hover:bg-amber-500">
                            Je vote pour {{ $candidate->first_name }}
                        </button>
                    </form>
                @endif

                @include('partials.share_buttons', [
                    'url' => $candidate->profile_url,
                    'text' => 'Vote pour ' . $candidate->first_name . ' au WebCamp 2026 !',
                ])
            </div>
        </div>
    </div>

    <p class="mt-4 text-xs text-gray-500">
        Un seul vote par personne et par 24 heures. Les fraudes sont détectées et invalidées automatiquement.
    </p>
</section>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        window.voteCounter = function (slug, initial) {
            return {
                count: initial,
                bumping: false,
                start() {
                    setInterval(() => this.poll(), 8000);
                },
                async poll() {
                    try {
                        const res = await fetch(`/api/candidates/${encodeURIComponent(slug)}/vote-count`, {
                            headers: { Accept: 'application/json' },
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (typeof data.count === 'number' && data.count !== this.count) {
                            this.count = data.count;
                            this.bumping = true;
                            setTimeout(() => { this.bumping = false; }, 400);
                        }
                    } catch (e) {
                        // silent fail — polling will retry
                    }
                },
            };
        };
    });
</script>
@endpush
@endsection
