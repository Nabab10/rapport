@extends('layouts.app')
@section('title', 'Se connecter')

@section('content')
    <div class="flex flex-col justify-center items-center bg-gradient-to-br from-orange-50 to-blue-100 md:mt-20 md:p-10">

        <!-- Nom de la plateforme en haut -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-extrabold bg-gradient-to-r from-orange-500 to-blue-600 bg-clip-text text-transparent">
    <span class="first-letter:text-6xl first-letter:font-extrabold first-letter:text-orange-500">m</span>ission report manager
</h1>

            <p class="text-gray-600 mt-2">Gérez et classez efficacement vos rapports de missions</p>
        </div>

        <!-- Card de connexion -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            <!-- Titre -->
            <h2 class="text-2xl font-bold text-gray-800 text-center">Connexion</h2>
            <p class="text-gray-500 text-sm text-center mt-2">Connectez-vous à votre compte</p>

            <form id="loginForm" method="POST" action="{{ route('login.submit') }}" data-errors='@json($errors->all())'
                data-success="{{ session('success') }}" data-error="{{ session('error') }}">
                @csrf

                <!-- Email -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3"
                        placeholder="exemple@mail.com">
                </div>

                <!-- Mot de passe -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                            class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 pr-10"
                            placeholder="••••••••">
                        <button type="button" id="togglePassword"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700">
                            👁️
                        </button>
                    </div>
                </div>

                <!-- Bouton Connexion -->
                <div class="mt-6">
                    <button type="submit" id="loginButton"
                        class="w-full bg-gradient-to-r from-orange-500 to-blue-600 text-white py-3 rounded-xl shadow hover:shadow-lg transform hover:-translate-y-0.5 transition duration-200 flex justify-center items-center">
                        <span class="button-text">Se connecter</span>
                        <svg id="buttonSpinner" class="animate-spin ml-2 h-5 w-5 text-white hidden"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </button>

                </div>
            </form>
        </div>
    </div>

    <!-- Toastify -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function () {
            // Toggle mot de passe
            $("#togglePassword").on("click", function () {
                const input = $("#password");
                const type = input.attr("type") === "password" ? "text" : "password";
                input.attr("type", type);
            });

            const form = $("#loginForm");
            const button = $("#loginButton");
            const spinner = $("#buttonSpinner");

            form.on("submit", function (e) {
                e.preventDefault(); // Empêche le rechargement
                const email = $("#email").val().trim();
                const password = $("#password").val().trim();

                // Validation simple
                if (!email || !password) {
                    Toastify({
                        text: "Veuillez remplir tous les champs",
                        backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                        duration: 3000
                    }).showToast();
                    return;
                }

                // Désactiver le bouton + spinner
                button.prop("disabled", true);
                spinner.removeClass("hidden");
                button.find(".button-text").text("Connexion...");

                // --- Envoi AJAX ---
                $.ajax({
                    url: form.attr("action"),
                    method: "POST",
                    data: form.serialize(),
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            Toastify({
                                text: response.message,
                                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                                duration: 2500
                            }).showToast();

                            // Redirection après petit délai
                            setTimeout(() => {
                                window.location.href = "{{ route('dashbord') }}";
                            }, 2500);
                        } else {
                            Toastify({
                                text: response.message,
                                backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                                duration: 3000
                            }).showToast();
                        }
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || "Erreur serveur";
                        Toastify({
                            text: message,
                            backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                            duration: 3000
                        }).showToast();
                    },
                    complete: function () {
                        // Réactiver le bouton et cacher le spinner
                        button.prop("disabled", false);
                        spinner.addClass("hidden");
                        button.find(".button-text").text("Se connecter");
                    }
                });
            });
        });
    </script>


@endsection