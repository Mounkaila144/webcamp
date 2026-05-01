@extends('layouts.public')

@section('title', 'Dev — Layout public')
@section('content')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-bold text-gray-900">Layout public — page de validation</h1>
        <p class="mt-3 text-gray-700">
            Cette page existe uniquement pour valider visuellement le layout public
            (header, footer, breakpoints, typo, vite). Elle sera retirée en fin
            d'Epic 1.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-md border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Mobile</p>
                <p class="mt-1 font-semibold text-gray-900">320px</p>
            </div>
            <div class="rounded-md border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Tablette</p>
                <p class="mt-1 font-semibold text-gray-900">768px</p>
            </div>
            <div class="rounded-md border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Desktop</p>
                <p class="mt-1 font-semibold text-gray-900">1024px+</p>
            </div>
        </div>
    </section>
@endsection
