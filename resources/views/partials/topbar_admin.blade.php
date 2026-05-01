<header class="flex h-14 items-center justify-between border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-amber-400 font-bold text-gray-900 lg:hidden">W</span>
        <h1 class="text-sm font-semibold text-gray-900">@yield('page_title', 'Administration')</h1>
    </div>

    <div class="flex items-center gap-3 text-sm">
        <a href="{{ url('/') }}" class="text-gray-500 hover:text-gray-900">Voir le site →</a>

        @if (auth()->check() && \Illuminate\Support\Facades\Route::has('admin.logout'))
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="rounded-md border border-gray-200 px-3 py-1.5 text-gray-700 hover:bg-gray-100">
                    Déconnexion
                </button>
            </form>
        @endif
    </div>
</header>
