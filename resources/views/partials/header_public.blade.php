<header class="border-b border-gray-100 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="brand-logo text-3xl sm:text-4xl" aria-label="WebCamp 2026">
            <span class="brand-web">Web</span><span class="brand-camp">Camp</span>
            <span class="brand-year">2026</span>
        </a>

        <nav class="hidden items-center gap-6 text-sm font-medium text-gray-700 sm:flex">
            <a href="{{ url('/') }}" class="hover:text-[#2596be]">Accueil</a>
            <a href="{{ url('/classement') }}" class="hover:text-[#2596be]">Classement</a>
            <a href="{{ url('/formations') }}" class="hover:text-[#2596be]">Formations</a>
            <a href="{{ url('/conditions') }}" class="hover:text-[#2596be]">Conditions</a>
            <a href="{{ url('/recuperer-profil') }}" class="hover:text-[#2596be]">Récupérer mon profil</a>
        </nav>

        <a href="{{ url('/inscription') }}"
           class="inline-flex items-center rounded-md bg-gradient-to-r from-[#2596be] to-[#da292e] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:shadow-md hover:-translate-y-0.5">
            Je participe
        </a>
    </div>
</header>
