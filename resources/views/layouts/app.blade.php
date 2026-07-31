    <!DOCTYPE html>
    <html lang="en">

    <head>
        <link rel="icon" type="image/png" href="{{ asset('Assets/Images/favicon.png') }}">

        @yield('meta')

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('Assets/css/resource.css') }}?v=1.4.0">

    </head>

    <body>
        <div id="preloader">
            <div class="loader">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <p>Building the Future…</p>
        </div>

        @if (!isset($hideFooter))
            @include('partials.header')
        @endif

        <div class="main-content">
            @yield('content')

            @if (!isset($hideFooter))
                @include('partials.popup')
            @endif
        </div>

        @if (!isset($hideFooter))
            @include('partials.footer')
        @endif

        @yield('scripts')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>
        <script src="{{ asset('Assets/js/script.js') }}?v=1.3.0"></script>
    </body>

    </html>
