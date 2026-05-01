<aside class="hidden border-r border-gray-200 bg-white lg:flex lg:w-64 lg:flex-col">
    <div class="flex h-14 items-center gap-2 border-b border-gray-200 px-4">
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-amber-400 font-bold text-gray-900">W</span>
        <span class="text-sm font-semibold text-gray-900">Admin · WebCamp</span>
    </div>

    <nav class="flex-1 overflow-y-auto px-2 py-4 text-sm">
        @php
            $items = [
                ['label' => 'Tableau de bord', 'route' => 'admin.dashboard',  'fallback' => '/admin'],
                ['label' => 'Candidats',       'route' => 'admin.candidates', 'fallback' => '/admin/candidats'],
                ['label' => 'Votes',           'route' => 'admin.votes',      'fallback' => '/admin/votes'],
                ['label' => 'Audit log',       'route' => 'admin.audit',      'fallback' => '/admin/audit-log'],
                ['label' => 'Export CSV',      'route' => 'admin.export',     'fallback' => '/admin/export'],
            ];
        @endphp

        <ul class="space-y-1">
            @foreach ($items as $item)
                @php
                    $href = \Illuminate\Support\Facades\Route::has($item['route'])
                        ? route($item['route'])
                        : url($item['fallback']);
                    $active = request()->fullUrlIs($href . '*');
                @endphp
                <li>
                    <a href="{{ $href }}"
                       class="block rounded-md px-3 py-2 font-medium {{ $active ? 'bg-amber-100 text-amber-900' : 'text-gray-700 hover:bg-gray-100' }}">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="border-t border-gray-200 px-4 py-3 text-xs text-gray-500">
        Connecté : {{ optional(auth()->user())->name ?? '—' }}
    </div>
</aside>
