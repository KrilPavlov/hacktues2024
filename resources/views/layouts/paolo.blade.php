<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Paolo B2B Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    @stack('head_scripts')
    <style>
        :root {
            --primary: #FE6D02;
            --dark-primary: #e25f00;
            --gray: #A8AFC1;
            --focus-color: #fe6b027e;
        }

        body {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            flex-direction: column;
        }

        .container-fluid {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .row {
            flex-grow: 1;
        }

        .hero-img {
            min-height: 40vh;
            height: 100%;
            width: 100%;
            object-fit: cover;
            object-position: 10%;
        }

        .link {
            text-decoration: none;
            color: var(--primary);

            &:hover {
                color: var(--dark-primary);
                text-decoration: underline;
            }
        }

        .btn-primary {
            background-color: var(--primary);
            height: 50px;
            border-width: 0px;
            display: flex;
            align-items: center;
            justify-content: center;

            &:hover {
                background-color: var(--dark-primary);
            }

            &:active,
            &:focus,
            &:focus-visible {
                background-color: var(--dark-primary) !important;
                translate: 0 1px;
            }

            &:focus-visible {
                box-shadow: 0 0 0.25rem var(--focus-color);
            }
        }

        .text--info {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 30px;
        }

        h1,
        h2 {
            font-size: 20px;
            font-weight: normal;
        }

        .b2b-logo {
            margin: 60px auto 50px;
            object-fit: contain;
            width: 210px;
        }

        .forgotten-password-link {
            display: block;
            width: 100%;
            text-align: end;
            margin-block: 10px 30px;
        }

        hr {
            margin-block: 30px;
            color: var(--gray);
        }

        section:last-of-type {
            margin-bottom: 80px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 .25rem var(--focus-color);
            border-color: var(--primary);
        }

        @media screen and (max-width: 992px) {
            .hero-img {
                mask-image: linear-gradient(to bottom, black 50%, transparent);
                margin-bottom: -50px;
            }
        }
        #toast {
            position: absolute;
            top: 20px;
            right: 20px;
        }
    </style>
    <style>
        .hero-img,
        .b2b-logo,
        section {
            opacity: 0;
            translate: -25px 0;
            animation: fadeIn 550ms ease-out forwards;
        }

        .hero-img {
            translate: 25px 0;
        }
        @media screen and (max-width: 992px) {
            .hero-img {
                translate: 0;
            }
            .b2b-logo, section {
                translate: 0 25px;
            }
        }
        @keyframes fadeIn {
            to {
                opacity: 1;
                translate: 0 0;
            }
        }
    </style>
</head>

<body>
    @if (Session::has('success'))
        <div id="toast" class="toast fade align-items-center text-bg-success border-0" role="alert"
            data-bs-animation="true" data-bs-autohide="true" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ Session::get('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    @endif
    <div class="container-fluid">
        <div class="row flex-wrap-reverse">
            <div class="col-12 col-lg-5 offset-lg-1 d-flex flex-column justify-content-center">
                <img src="{{ asset('assets/images/paolo-logo.png') }}" alt="Paolo logo" class="b2b-logo">
                @yield('content')
            </div>
            <div class="col-12 col-lg-5 offset-lg-1 p-0">
                <img class="hero-img" src="{{ asset('assets/images/paolo_login-page.webp') }}" alt="Paolo">
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous">
    </script>
    <script>
        const toast = document.getElementById('toast');
        if (toast) {
            const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toast)
            toastBootstrap.show()
        }
    </script>
    @stack('scripts')
</body>

</html>
