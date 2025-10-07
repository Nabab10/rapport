<header class="bg-white">
    <div class="container mx-auto flex items-center justify-between py-4">
        <!-- Logo à gauche -->
        <div class="flex items-center">
            <a href="{{ route('dashbord') }}">
                <img src="{{ asset('storage/delcom.png') }}" alt="Logo Delcom" class="h-12 w-auto cursor-pointer">
            </a>
        </div>

        <!-- Bouton menu mobile -->
        <div class="md:hidden">
            <button id="mobile-menu-btn" class="text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>
</header>