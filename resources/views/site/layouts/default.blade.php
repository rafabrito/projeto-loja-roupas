<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('site.includes.head')

        <!-- CSS específico de uma página -->
        @stack('styles')

        @stack('schema')
    </head>

    <body class="bg-light has-mobile-bottom-nav">
        <header id="siteHeader" class="site-header-sticky">
            @include('site.includes.header-home')
        </header>

        <main>
            @yield('content')
        </main>

        <div class="container-xl px-4 mt-5 border-top bg-white">
            <footer class="py-5">
                @include('site.includes.footer')
            </footer>
        </div>

        <button type="button"
                id="backToNavbarBtn"
                class="btn btn-dark back-to-navbar-btn d-none d-lg-inline-flex align-items-center justify-content-center"
                aria-label="Voltar ao início da página">
            <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
        </button>

        @include('site.includes.mobile-bottom-nav')

        <!-- Js Global -->
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
        <script src="{{ asset('js/app.js')}}"></script>

        <!-- JS específico de uma página -->
        @stack('scripts')
    </body>
</html>