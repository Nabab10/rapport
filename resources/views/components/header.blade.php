<header class="border-b border-gray-200 shadow-sm sticky top-0 z-50 backdrop-blur-sm bg-white/95">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Logo à gauche -->
            <div class="flex items-center">
                <a href="{{ route('dashbord') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('storage/delcom.png') }}" alt="Logo Delcom"
                        class="h-10 w-auto transition-transform duration-200 group-hover:scale-105">
                   
                </a>
            </div>

            <!-- Navigation et infos utilisateur -->
            <div class="flex items-center gap-6">
                @auth
                    <!-- User Profile Desktop -->
                    <div class="hidden md:flex items-center gap-4">
                        <!-- User Info Card -->
                        <div class="flex items-center gap-3 bg-gray-50 rounded-xl px-4 py-2 border border-gray-200">
                            <!-- Avatar avec initiales -->
                            <div class="relative">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow-md">
                                    {{ strtoupper(substr(Auth::user()->nom, 0, 2)) }}
                                </div>
                                <!-- Status indicator -->
                                <span class="absolute -bottom-0.5 -right-0.5 flex h-3.5 w-3.5">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span
                                        class="relative inline-flex rounded-full h-3.5 w-3.5 bg-green-500 border-2 border-white"></span>
                                </span>
                            </div>

                            <!-- User Details -->
                            <div class="leading-tight">
                                <div class="text-sm font-semibold text-gray-900">{{ Auth::user()->nom }}</div>
                                <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                            </div>
                        </div>

                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="inline-block">
                            @csrf
                            <button type="submit"
                                class="group flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-medium hover:shadow-lg hover:scale-105 transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-0.5 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span class="text-sm">Déconnexion</span>
                            </button>
                        </form>
                    </div>
                @endauth

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn"
                        class="p-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>


<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function () {
        // Bouton déconnexion
        $("form[action='{{ route('logout') }}']").on("submit", function (e) {
            e.preventDefault(); // Empêche le submit classique

            const form = $(this);
            const button = form.find("button");
            button.prop("disabled", true);

            $.ajax({
                url: form.attr("action"),
                type: "POST",
                data: form.serialize(),
                success: function (response) {
                    if (response.success) {
                        Toastify({
                            text: response.message,
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                            duration: 3000
                        }).showToast();

                        // Redirection après 1.5s
                        setTimeout(function () {
                            window.location.href = response.redirect;
                        }, 1500);
                    }
                },
                error: function (xhr) {
                    Toastify({
                        text: xhr.responseJSON?.message || "Une erreur est survenue",
                        backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                        duration: 3000
                    }).showToast();
                    button.prop("disabled", false); // Réactive le bouton
                }
            });
        });
    });
</script>