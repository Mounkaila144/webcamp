@extends('layouts.public')

@section('title', 'Récupérer mon profil — WebCamp 2026')

@section('content')
<section class="mx-auto max-w-md px-4 py-10 sm:px-6">
    <h1 class="text-2xl font-bold text-gray-900">Récupérer mon profil</h1>
    <p class="mt-2 text-sm text-gray-700">
        Saisis l'email ou le téléphone utilisé à l'inscription. On te renvoie le lien
        vers ton profil public.
    </p>

    @if (session('status'))
        <div class="mt-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('recovery.lookup') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="identifier" class="block text-sm font-medium text-gray-800">Email ou téléphone</label>
            <input type="text" id="identifier" name="identifier" required
                   value="{{ old('identifier') }}"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
            @error('identifier')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <button type="submit"
                class="inline-flex items-center justify-center rounded-md bg-amber-400 px-5 py-3 text-base font-semibold text-gray-900 shadow-sm hover:bg-amber-500">
            Retrouver mon profil
        </button>
    </form>
</section>
@endsection
