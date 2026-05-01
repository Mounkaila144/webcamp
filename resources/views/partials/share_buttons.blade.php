@php
    $shareText = $text ?? 'Vote pour moi au WebCamp 2026 !';
    $shareUrl = $url ?? url()->current();
    $encodedUrl  = urlencode($shareUrl);
    $encodedText = urlencode($shareText . ' ' . $shareUrl);
@endphp

<div class="mt-5 flex flex-wrap gap-2">
    <a href="https://wa.me/?text={{ $encodedText }}" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-100">
        WhatsApp
    </a>

    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 rounded-md border border-blue-300 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-100">
        Facebook
    </a>

    <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareText) }}&url={{ $encodedUrl }}" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-100">
        X / Twitter
    </a>

    <button type="button"
            onclick="navigator.clipboard.writeText('{{ addslashes($shareUrl) }}')"
            class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-100">
        Copier le lien
    </button>
</div>
