<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Rapport+ - Plateforme de Gestion de Rapports</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- SEO -->
    <meta name="description"
        content="Plateforme moderne de gestion et suivi des rapports. Génération, analyse et visualisation en temps réel.">
    <meta name="keywords" content="rapport, dashboard, gestion, entreprise, analyse, suivi, documentation, reporting">
    <!-- Open Graph -->
    <meta property="og:locale" content="fr_FR" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Rapport+ - Plateforme de Gestion de Rapports" />
    <meta property="og:site_name" content="Rapport" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/media/logos/favicon.ico" />

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />

    <!-- Global Stylesheets -->
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
</head>
<!--begin::Body-->

<body id="kt_body" class="bg-body">
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">
            <!--begin::Wrapper-->
            <div class="w-lg-500px bg-body rounded shadow-sm p-10 p-lg-15 mx-auto">
                <form id="loginForm" method="POST" action="{{ route('login.submit') }}"
                    data-errors='@json($errors->all())' data-success="{{ session('success') }}"
                    data-error="{{ session('error') }}">
                    @csrf
                    <div class="text-center mb-10">
                        <h1 class="text-dark mb-3">Se connecter</h1>

                    </div>
                    <div class="fv-row mb-10">
                        <!--begin::Label-->
                        <label class="form-label fs-6 fw-bolder text-dark">Email</label>
                        <input class="form-control form-control-lg form-control-solid" id="email" type="email"
                            name="email" value="{{ old('email') }}" placeholder="Votre email..." />
                        <!--end::Input-->
                    </div>
                    <!--end::Input group-->
                    <!--begin::Input group-->
                    <div class="fv-row mb-10">
                        <!-- Label -->
                        <div class="d-flex flex-stack mb-2">
                            <label class="form-label fw-bolder text-dark fs-6 mb-0">Mot de passe</label>
                        </div>

                        <!-- Input + Icon -->
                        <div class="position-relative">
                            <input class="form-control form-control-lg form-control-solid" type="password"
                                name="password" id="password" autocomplete="off" placeholder="Votre mot de passe..."
                                style="padding-right: 50px;" />

                            <!-- Eye Icon -->
                            <button type="button" id="togglePassword"
                                class="btn btn-sm btn-icon position-absolute translate-middle-y top-50 end-0 me-3"
                                style="background: transparent; border: none; padding: 0;">
                                <svg id="eyeIcon" class="svg-icon-2" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 4C7 4 2.73 7.11 1 11.5C2.73 15.89 7 19 12 19C17 19 21.27 15.89 23 11.5C21.27 7.11 17 4 12 4ZM12 16.5C9.24 16.5 7 14.26 7 11.5C7 8.74 9.24 6.5 12 6.5C14.76 6.5 17 8.74 17 11.5C17 14.26 14.76 16.5 12 16.5ZM12 8.5C10.07 8.5 8.5 10.07 8.5 12C8.5 13.93 10.07 15.5 12 15.5C13.93 15.5 15.5 13.93 15.5 12C15.5 10.07 13.93 8.5 12 8.5Z"
                                        fill="currentColor" />
                                </svg>
                                <svg id="eyeSlashIcon" class="svg-icon-2 d-none" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 7C14.76 7 17 9.24 17 12C17 12.65 16.87 13.26 16.64 13.82L19.56 16.74C21.07 15.49 22.26 13.86 23 12C21.27 7.61 17 4.5 12 4.5C10.6 4.5 9.26 4.75 8 5.2L10.17 7.37C10.74 7.13 11.35 7 12 7ZM2 4.27L4.28 6.55L4.73 7C3.08 8.3 1.78 10.02 1 12C2.73 16.39 7 19.5 12 19.5C13.55 19.5 15.03 19.2 16.38 18.66L16.81 19.09L19.73 22L21 20.73L3.27 3L2 4.27ZM7.53 9.8L9.08 11.35C9.03 11.56 9 11.77 9 12C9 13.66 10.34 15 12 15C12.22 15 12.44 14.97 12.65 14.92L14.2 16.47C13.53 16.8 12.79 17 12 17C9.24 17 7 14.76 7 12C7 11.21 7.2 10.47 7.53 9.8ZM11.84 9.02L14.99 12.17L15.01 12.01C15.01 10.35 13.67 9.01 12.01 9.01L11.84 9.02Z"
                                        fill="currentColor" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!--end::Input group-->
                    <!--begin::Actions-->
                    <div class="text-center">
                        <!--begin::Submit button-->
                        <button type="submit" id="loginButton" class="btn btn-lg btn-primary w-100 mb-5">
                            <span id="buttonText" class="indicator-label">Se connecter</span>
                            <span id="buttonSpinner" class="indicator-progress d-none">Veuillez patienter...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                        <!--end::Submit button-->

                    </div>
                    <!--end::Actions-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Authentication - Sign-in-->
    </div>
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
    <script src="assets/js/custom/authentication/sign-in/general.js"></script>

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
                $("#eyeIcon").toggleClass("d-none");
                $("#eyeSlashIcon").toggleClass("d-none");
            });

            const form = $("#loginForm");
            const button = $("#loginButton");
            const spinner = $("#buttonSpinner");
            const buttonText = $("#buttonText");

            form.on("submit", function (e) {
                e.preventDefault();
                const email = $("#email").val().trim();
                const password = $("#password").val().trim();

                // Validation simple
                if (!email || !password) {
                    Toastify({
                        text: "Veuillez remplir tous les champs",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#ef4444"
                    }).showToast();
                    return;
                }

                // Désactiver le bouton + spinner
                button.prop("disabled", true);
                spinner.removeClass("d-none");
                buttonText.text("Connexion...");

                // Envoi AJAX
                $.ajax({
                    url: form.attr("action"),
                    method: "POST",
                    data: form.serialize(),
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            Toastify({
                                text: response.message || "Connexion réussie",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "#50cd90"
                            }).showToast();

                            setTimeout(() => {
                                window.location.href = "{{ route('dashbord') }}";
                            }, 1000);
                        } else {
                            Toastify({
                                text: response.message || "Erreur de connexion",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "#ef4444"
                            }).showToast();
                        }
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || "Erreur serveur";
                        Toastify({
                            text: message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#ef4444"
                        }).showToast();
                    },
                    complete: function () {
                        button.prop("disabled", false);
                        spinner.addClass("d-none");
                        buttonText.text("Se connecter");
                    }
                });
            });
        });
    </script>
</body>
<!--end::Body-->

</html>