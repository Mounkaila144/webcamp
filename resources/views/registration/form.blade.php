@extends('layouts.public')

@section('title', 'Inscription — WebCamp 2026')
@section('meta_description', 'Inscris-toi au concours WebCamp 2026. Formulaire rapide, mobile-first.')

@section('content')
<section class="mx-auto max-w-2xl px-4 py-8 sm:px-6 sm:py-12">
    <a href="{{ url('/') }}" class="text-sm text-amber-700 hover:text-amber-800">← Retour à l'accueil</a>

    <h1 class="mt-2 text-3xl font-bold text-gray-900">Mon inscription</h1>
    <p class="mt-2 text-gray-700">
        Tous les champs sont obligatoires. Le formulaire prend moins de deux minutes.
    </p>

    @if (session('error'))
        <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data"
          x-data="{ submitting: false }" @submit="submitting = true"
          class="mt-6 space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-800">Prénom</label>
                <input type="text" id="first_name" name="first_name" autocomplete="given-name"
                       value="{{ old('first_name') }}" required minlength="2" maxlength="60"
                       aria-describedby="first_name_error"
                       class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
                @error('first_name')<p id="first_name_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-800">Nom</label>
                <input type="text" id="last_name" name="last_name" autocomplete="family-name"
                       value="{{ old('last_name') }}" required minlength="2" maxlength="60"
                       aria-describedby="last_name_error"
                       class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
                @error('last_name')<p id="last_name_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-800">Email</label>
            <input type="email" id="email" name="email" inputmode="email" autocomplete="email"
                   value="{{ old('email') }}" required maxlength="120"
                   aria-describedby="email_error"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
            @error('email')<p id="email_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-800">Téléphone (Niger)</label>
            <input type="tel" id="phone" name="phone" inputmode="tel" autocomplete="tel"
                   value="{{ old('phone') }}" required placeholder="ex. 90 12 34 56"
                   aria-describedby="phone_error phone_help"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
            <p id="phone_help" class="mt-1 text-xs text-gray-500">8 chiffres, commence par 6, 7, 8 ou 9.</p>
            @error('phone')<p id="phone_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="university" class="block text-sm font-medium text-gray-800">Université / école</label>
            <input type="text" id="university" name="university" list="universities"
                   value="{{ old('university') }}" required maxlength="120"
                   aria-describedby="university_error"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
            <datalist id="universities">
                @foreach ($universities as $uni)
                    <option value="{{ $uni }}"></option>
                @endforeach
            </datalist>
            @error('university')<p id="university_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="study_level" class="block text-sm font-medium text-gray-800">Niveau d'étude</label>
            <select id="study_level" name="study_level" required
                    aria-describedby="study_level_error"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-amber-400 focus:ring-amber-400">
                <option value="" disabled {{ old('study_level') ? '' : 'selected' }}>Choisir…</option>
                @foreach ($studyLevels as $level)
                    <option value="{{ $level }}" @selected(old('study_level') === $level)>{{ $level }}</option>
                @endforeach
            </select>
            @error('study_level')<p id="study_level_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="photo" class="block text-sm font-medium text-gray-800">Photo (portrait)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" capture="user" required
                   aria-describedby="photo_help photo_error"
                   class="mt-1 block w-full text-sm">
            <p id="photo_help" class="mt-1 text-xs text-gray-500">JPG, PNG ou WEBP — 5 Mo max.</p>
            @error('photo')<p id="photo_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <fieldset class="space-y-3 rounded-md border border-gray-200 bg-gray-50 p-4">
            <legend class="px-2 text-sm font-medium text-gray-800">Engagements</legend>

            <label class="flex items-start gap-2 text-sm text-gray-700">
                <input type="checkbox" name="consent_terms" value="1" required class="mt-1">
                <span>J'accepte les <a href="{{ url('/conditions') }}" class="text-amber-700 underline">conditions de participation</a>.</span>
            </label>
            @error('consent_terms')<p class="text-sm text-red-700">{{ $message }}</p>@enderror

            <label class="flex items-start gap-2 text-sm text-gray-700">
                <input type="checkbox" name="consent_image_rights" value="1" required class="mt-1">
                <span>J'autorise PTR Niger à utiliser ma photo dans le cadre du concours (droit à l'image).</span>
            </label>
            @error('consent_image_rights')<p class="text-sm text-red-700">{{ $message }}</p>@enderror

            <label class="flex items-start gap-2 text-sm text-gray-700">
                <input type="checkbox" name="consent_age" value="1" required class="mt-1">
                <span>Je confirme avoir 18 ans ou plus.</span>
            </label>
            @error('consent_age')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        </fieldset>

        <button type="submit" :disabled="submitting"
                class="inline-flex w-full items-center justify-center rounded-md bg-amber-400 px-5 py-3 text-base font-semibold text-gray-900 shadow-sm hover:bg-amber-500 disabled:opacity-60 sm:w-auto">
            <span x-show="!submitting">Valider mon inscription</span>
            <span x-show="submitting" x-cloak>Envoi en cours…</span>
        </button>
    </form>
</section>
@endsection
