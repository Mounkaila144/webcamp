@extends('layouts.public')

@section('title', 'WebCamp 2026 — CODEZ · INNOVEZ · GAGNEZ')
@section('meta_description', 'Concours étudiant WebCamp 2026 organisé par PTR Niger. Inscris-toi avant le 9 mai 2026 et tente de gagner un bon de formation chez PTR Niger.')

@section('content')
{{-- HERO --}}
<section class="relative overflow-hidden bg-gradient-to-br from-amber-50 via-white to-orange-50">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-amber-200/50 blur-3xl"></div>
        <div class="absolute top-1/2 -left-32 h-80 w-80 rounded-full bg-orange-200/40 blur-3xl"></div>
        <div class="absolute bottom-0 right-1/3 h-64 w-64 rounded-full bg-yellow-100/50 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-24">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-amber-300/60 bg-white/80 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-amber-900 shadow-sm backdrop-blur">
                    <span class="inline-block h-2 w-2 animate-pulse rounded-full bg-amber-500"></span>
                    9 — 10 mai 2026 · Niamey, Niger
                </p>

                <h1 class="brand-logo mt-5 text-6xl sm:text-7xl lg:text-8xl">
                    <span class="brand-web">Web</span><span class="brand-camp">Camp</span>
                </h1>
                <p class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">
                    CODEZ <span class="bg-gradient-to-r from-amber-500 to-orange-500 bg-clip-text text-transparent">·</span>
                    INNOVEZ <span class="bg-gradient-to-r from-amber-500 to-orange-500 bg-clip-text text-transparent">·</span>
                    GAGNEZ
                </p>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-gray-700">
                    Le grand concours étudiant
                    <span class="brand-logo text-xl align-baseline"><span class="brand-web">Web</span><span class="brand-camp">Camp</span></span>
                    <strong class="text-gray-900">2026</strong> de PTR Niger.
                    Inscris-toi, partage ton profil, et fais voter ta communauté.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('registration.create') }}"
                       class="group inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-amber-400 to-orange-500 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-amber-500/30 transition hover:shadow-xl hover:shadow-amber-500/40 hover:-translate-y-0.5">
                        Je m'inscris
                        <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('ranking') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white/80 px-6 py-3 text-base font-semibold text-gray-800 backdrop-blur transition hover:bg-white hover:border-gray-400">
                        Voir le classement
                    </a>
                    <a href="https://wa.me/?text={{ urlencode('Inscris-toi au WebCamp 2026 → ' . url('/')) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg border border-emerald-300 bg-emerald-50 px-6 py-3 text-base font-semibold text-emerald-800 transition hover:bg-emerald-100">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.71.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        WhatsApp
                    </a>
                </div>

                <div x-data="webcampCountdown('2026-05-09T00:00:00+01:00')" x-init="start()"
                     class="mt-10 grid max-w-md grid-cols-4 gap-3 text-center">
                    <div class="rounded-xl border border-amber-100 bg-white/90 p-3 shadow-sm backdrop-blur">
                        <p class="text-2xl font-extrabold text-gray-900 sm:text-3xl" x-text="d">0</p>
                        <p class="text-[10px] uppercase tracking-wider text-gray-500 sm:text-xs">jours</p>
                    </div>
                    <div class="rounded-xl border border-amber-100 bg-white/90 p-3 shadow-sm backdrop-blur">
                        <p class="text-2xl font-extrabold text-gray-900 sm:text-3xl" x-text="h">0</p>
                        <p class="text-[10px] uppercase tracking-wider text-gray-500 sm:text-xs">heures</p>
                    </div>
                    <div class="rounded-xl border border-amber-100 bg-white/90 p-3 shadow-sm backdrop-blur">
                        <p class="text-2xl font-extrabold text-gray-900 sm:text-3xl" x-text="m">0</p>
                        <p class="text-[10px] uppercase tracking-wider text-gray-500 sm:text-xs">min</p>
                    </div>
                    <div class="rounded-xl border border-amber-100 bg-white/90 p-3 shadow-sm backdrop-blur">
                        <p class="text-2xl font-extrabold text-gray-900 sm:text-3xl" x-text="s">0</p>
                        <p class="text-[10px] uppercase tracking-wider text-gray-500 sm:text-xs">sec</p>
                    </div>
                </div>
            </div>

            {{-- Visuel développeurs + Prix --}}
            <div class="space-y-6">
                {{-- Image développeurs --}}
                <div class="relative">
                    <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-[#2596be] to-[#da292e] opacity-50 blur"></div>
                    <div class="relative overflow-hidden rounded-2xl ring-1 ring-white/40 shadow-2xl">
                        <img src="{{ asset('dev.png') }}"
                             alt="Deux étudiants en train de coder sur leurs ordinateurs portables"
                             loading="eager"
                             fetchpriority="high"
                             class="block h-56 w-full object-cover object-right sm:h-72 lg:h-80">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-gray-900/70 via-gray-900/10 to-transparent"></div>
                        <div class="absolute bottom-3 left-4 right-4 flex items-end justify-between gap-3">
                            <div class="text-white">
                                <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Build · Code · Innovate</p>
                                <p class="text-sm font-medium text-white/90">Rejoins la nouvelle vague de devs nigériens</p>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur ring-1 ring-white/30">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Live 2026
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Prix card --}}
                <div class="relative">
                    <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-amber-300 to-orange-400 opacity-40 blur"></div>
                    <div class="relative rounded-2xl border border-amber-200 bg-white p-7 shadow-xl">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L23 12l-5.714 2.143L15 21l-2.286-6.857L7 12l5.714-2.143L15 3z"/></svg>
                        </span>
                        <h2 class="text-xl font-bold text-gray-900">Les prix à gagner</h2>
                    </div>
                    <ul class="mt-5 space-y-3 text-sm">
                        <li class="flex items-center justify-between rounded-lg border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 px-4 py-3">
                            <span class="flex items-center gap-2 font-semibold text-amber-900"><span class="text-2xl">🥇</span> 1<sup>er</sup> prix</span>
                            <span class="text-right font-bold text-gray-900">600&nbsp;000 FCFA<br><span class="text-xs font-medium text-gray-600">+ ordinateur</span></span>
                        </li>
                        <li class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                            <span class="flex items-center gap-2 font-semibold text-gray-800"><span class="text-2xl">🥈</span> 2<sup>e</sup> prix</span>
                            <span class="text-right font-bold text-gray-900">400&nbsp;000 FCFA<br><span class="text-xs font-medium text-gray-600">+ smartphone</span></span>
                        </li>
                        <li class="flex items-center justify-between rounded-lg border border-orange-200 bg-orange-50/60 px-4 py-3">
                            <span class="flex items-center gap-2 font-semibold text-orange-900"><span class="text-2xl">🥉</span> 3<sup>e</sup> prix</span>
                            <span class="font-bold text-gray-900">200&nbsp;000 FCFA</span>
                        </li>
                    </ul>

                    <p class="mt-5 flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                        <svg class="mt-0.5 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><strong>Important :</strong> les prix sont des <strong>bons de formation</strong> chez PTR Niger.</span>
                    </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- POURQUOI --}}
<section class="border-t border-gray-100 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-600">Pourquoi participer ?</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Plus qu'un concours, un tremplin</h2>
            <p class="mx-auto mt-3 max-w-2xl text-gray-600">Visibilité, compétences et cadeaux : tout ce qu'il faut pour booster ton parcours étudiant.</p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:-translate-y-1 hover:border-amber-300 hover:shadow-lg">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 8a3 3 0 10-6 0v1H7a2 2 0 00-2 2v8a2 2 0 002 2h10a2 2 0 002-2v-8a2 2 0 00-2-2h-2V8z M12 14v3"/></svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-gray-900">Visibilité</h3>
                <p class="mt-2 text-gray-600">Ton profil est partagé par tes amis, ta famille et toute ta communauté étudiante.</p>
            </div>
            <div class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:-translate-y-1 hover:border-amber-300 hover:shadow-lg">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-gray-900">Formation</h3>
                <p class="mt-2 text-gray-600">Gagne un <strong>bon de formation</strong> certifiante chez PTR Niger et acquiers des compétences recherchées.</p>
            </div>
            <div class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:-translate-y-1 hover:border-amber-300 hover:shadow-lg">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-gray-900">Matériel</h3>
                <p class="mt-2 text-gray-600">Ordinateur ou smartphone offerts aux deux premiers du classement final.</p>
            </div>
        </div>
    </div>
</section>

{{-- ÉQUIPE / FORMATIONS --}}
<section class="relative overflow-hidden border-t border-gray-100 bg-gradient-to-br from-gray-900 via-gray-900 to-amber-900 text-white">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-30">
        <div class="absolute -top-32 left-1/3 h-96 w-96 rounded-full bg-amber-500 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-orange-500 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
            <div class="order-2 lg:order-1">
                <p class="text-sm font-semibold uppercase tracking-wider text-amber-300">Ils l'ont fait avant toi</p>
                <h2 class="mt-2 text-3xl font-bold sm:text-4xl">Une communauté de talents formés par PTR Niger</h2>
                <p class="mt-4 text-gray-200">
                    Chaque année, des dizaines d'étudiants nigériens obtiennent leur certification grâce aux formations
                    PTR Niger : développement web, e-commerce Chine-Afrique, marketing digital. Le WebCamp 2026
                    est ta porte d'entrée vers cette communauté.
                </p>

                <dl class="mt-8 grid grid-cols-3 gap-4">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <dt class="text-xs uppercase tracking-wider text-amber-300">Diplômés</dt>
                        <dd class="mt-1 text-2xl font-extrabold">200+</dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <dt class="text-xs uppercase tracking-wider text-amber-300">Formations</dt>
                        <dd class="mt-1 text-2xl font-extrabold">12</dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <dt class="text-xs uppercase tracking-wider text-amber-300">Années</dt>
                        <dd class="mt-1 text-2xl font-extrabold">5+</dd>
                    </div>
                </dl>

                <div class="mt-8">
                    <a href="{{ route('pages.formations') }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-gray-900 transition hover:bg-amber-100">
                        Découvrir les formations
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <div class="relative">
                    <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-amber-400 to-orange-500 opacity-50 blur-lg"></div>
                    <img src="{{ asset('equipe.jpeg') }}"
                         alt="Étudiants diplômés des formations PTR Niger"
                         loading="lazy"
                         class="relative w-full rounded-2xl object-cover shadow-2xl ring-1 ring-white/10">
                    <div class="absolute bottom-4 left-4 right-4 rounded-xl bg-black/60 px-4 py-3 text-xs backdrop-blur">
                        <p class="font-semibold text-amber-300">Promotion e-Commerce Chine-Afrique</p>
                        <p class="text-gray-200">Cérémonie de remise des certificats — PTR Niger</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- COMMENT CA MARCHE --}}
<section class="border-t border-gray-100 bg-gray-50">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-600">3 étapes simples</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Comment ça marche&nbsp;?</h2>
        </div>

        <ol class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-3">
            <li class="relative rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <span class="absolute -top-4 left-6 inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-sm font-bold text-white shadow">1</span>
                <h3 class="mt-3 text-lg font-bold text-gray-900">Je m'inscris</h3>
                <p class="mt-2 text-gray-600">Formulaire mobile-first en moins de 90 secondes. Pas de paperasse.</p>
            </li>
            <li class="relative rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <span class="absolute -top-4 left-6 inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-sm font-bold text-white shadow">2</span>
                <h3 class="mt-3 text-lg font-bold text-gray-900">Je partage mon profil</h3>
                <p class="mt-2 text-gray-600">Lien WhatsApp, Facebook ou X — tes proches votent en 1 clic.</p>
            </li>
            <li class="relative rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <span class="absolute -top-4 left-6 inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-sm font-bold text-white shadow">3</span>
                <h3 class="mt-3 text-lg font-bold text-gray-900">Mes amis votent</h3>
                <p class="mt-2 text-gray-600">Le classement se met à jour en temps quasi-réel. Que le meilleur gagne&nbsp;!</p>
            </li>
        </ol>
    </div>
</section>

{{-- CTA FINAL --}}
<section class="border-t border-gray-100 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#2596be] via-[#6f3a8e] to-[#da292e] px-6 py-12 text-center shadow-xl sm:px-12">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-20">
                <div class="absolute -top-10 -left-10 h-48 w-48 rounded-full bg-white blur-2xl"></div>
                <div class="absolute -bottom-10 -right-10 h-56 w-56 rounded-full bg-white blur-2xl"></div>
            </div>
            <div class="relative">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">Prêt à tenter ta chance&nbsp;?</h2>
                <p class="mx-auto mt-3 max-w-2xl text-white/90">
                    Les inscriptions sont ouvertes jusqu'au <strong>9 mai 2026</strong>. Quelques minutes suffisent pour rejoindre l'aventure.
                </p>
                <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('registration.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-white px-7 py-3 text-base font-semibold text-gray-900 shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl">
                        Je m'inscris maintenant
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('ranking') }}"
                       class="inline-flex items-center justify-center rounded-lg border-2 border-white/70 px-7 py-3 text-base font-semibold text-white transition hover:bg-white/10">
                        Voir le classement
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        window.webcampCountdown = function (target) {
            return {
                target: new Date(target),
                d: 0, h: 0, m: 0, s: 0,
                interval: null,
                start() {
                    this.tick();
                    this.interval = setInterval(() => this.tick(), 1000);
                },
                tick() {
                    let diff = Math.max(0, (this.target.getTime() - Date.now()) / 1000);
                    this.d = Math.floor(diff / 86400);
                    this.h = Math.floor((diff % 86400) / 3600);
                    this.m = Math.floor((diff % 3600) / 60);
                    this.s = Math.floor(diff % 60);
                },
            };
        };
    });
</script>
@endpush
@endsection
