{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'RRA') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;700&display=swap" rel="stylesheet">

    {{-- <link href="{{ asset('fe/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fe/css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('fe/css/apexcharts.css') }}" rel="stylesheet">
    <link href="{{ asset('fe/css/tooplate-mini-finance.css') }}" rel="stylesheet"> --}}
    <link href="{{ asset('fe/css/bootstrap.min.css') }}?v={{ filemtime(public_path('fe/css/bootstrap.min.css')) }}"
        rel="stylesheet">
    <link href="{{ asset('fe/css/bootstrap-icons.css') }}?v={{ filemtime(public_path('fe/css/bootstrap-icons.css')) }}"
        rel="stylesheet">
    <link href="{{ asset('fe/css/apexcharts.css') }}?v={{ filemtime(public_path('fe/css/apexcharts.css')) }}"
        rel="stylesheet">
    <link
        href="{{ asset('fe/css/tooplate-mini-finance.css') }}?v={{ filemtime(public_path('fe/css/tooplate-mini-finance.css')) }}"
        rel="stylesheet">


    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}


    <style>
        @media (max-width: 767.98px) {
            .desktop-table {
                display: none;
            }

            .mobile-card {
                display: block;
            }
        }

        @media (min-width: 768px) {
            .mobile-card {
                display: none;
            }
        }
    </style>

    <!-- PWA Setup -->
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js')
                .then(() => console.log("Service Worker registered"))
                .catch(err => console.log("Service Worker registration failed:", err));
        }
    </script>

    @livewireStyles


</head>

<body>

    @include('partials.navbar')

    <div class="container-fluid">
        <div class="row">

            @include('partials.sidebar')

            {{-- Pesan --}}
            <!-- Toast Container -->
            @if (session('success') || session('error') || session('info'))
                <div id="toast-alert" class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
                    <div class="toast align-items-center text-white
            {{ session('success') ? 'bg-success' : (session('error') ? 'bg-danger' : 'bg-info') }}
            border-0 show fade"
                        role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('success') ?? (session('error') ?? session('info')) }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
                @if (session('success'))
                    <div class="toast align-items-center text-white bg-success border-0 show" role="alert"
                        aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                    </div>
                @elseif (session('info'))
                    <div class="toast align-items-center text-white bg-info border-0 show" role="alert"
                        aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('info') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                    </div>
                @elseif (session('error'))
                    <div class="toast align-items-center text-white bg-danger border-0 show" role="alert"
                        aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                {{ session('error') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                    </div>
                @endif
            </div> --}}

            {{-- Pesan --}}
            {{-- <main class="main-wrapper col-md-9 ms-sm-auto py-4 col-lg-9 px-md-4 border-start"> --}}
            <main class="main-wrapper col-lg-10 border-start ms-sm-auto">
                <div class="row my-2">
                    <div class="col-12">
                        <div class="custom-block bg-white p-4 rounded shadow-sm">
                            @yield('content')

                        </div>
                    </div>

                </div>
                @include('partials.footer')
            </main>

        </div>
    </div>

    <script src="{{ asset('fe/js/jquery.min.js') }}"></script>
    <script src="{{ asset('fe/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('fe/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('fe/js/custom.js') }}"></script>

    @livewireScripts
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastEl = document.querySelector('.toast');
            if (toastEl) {
                const bsToast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                bsToast.show();
            }
        });
    </script>

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.toast');
            toasts.forEach(toast => {
                const bsToast = new bootstrap.Toast(toast, {
                    delay: 3000
                });
                bsToast.show();
            });
        });
    </script> --}}
</body>

</html>
