<footer class="mt-12 border-t border-gray-200 bg-gray-50">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 text-sm text-gray-700 sm:grid-cols-3">
            <div>
                <p class="brand-logo text-2xl"><span class="brand-web">Web</span><span class="brand-camp">Camp</span></p>
                <p class="mt-2 text-gray-600">Concours étudiant organisé par PTR Niger.</p>
                <p class="mt-2 text-xs text-gray-500">
                    Les prix sont des bons de formation chez PTR Niger.
                </p>
            </div>

            <div>
                <p class="font-semibold text-gray-900">Liens utiles</p>
                <ul class="mt-2 space-y-1">
                    <li><a href="{{ url('/conditions') }}" class="hover:text-gray-900">Conditions de participation</a></li>
                    <li><a href="{{ url('/politique-confidentialite') }}" class="hover:text-gray-900">Politique de confidentialité</a></li>
                    <li><a href="{{ url('/mentions-legales') }}" class="hover:text-gray-900">Mentions légales</a></li>
                </ul>
            </div>

            <div>
                <p class="font-semibold text-gray-900">Contact</p>
                <p class="mt-2 text-gray-700">
                    <a href="tel:+22770212112" class="hover:text-gray-900">+227 70 21 21 12</a>
                </p>
                <p class="mt-1 text-gray-700">
                    <a href="https://wa.me/22770212112" class="hover:text-gray-900">WhatsApp PTR Niger</a>
                </p>
            </div>
        </div>

        <p class="mt-6 text-xs text-gray-500">
            © {{ now()->format('Y') }} PTR Niger. Tous droits réservés.
        </p>
    </div>
</footer>
