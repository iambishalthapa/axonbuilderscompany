<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Axon Builder')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery & PJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-pjax@2.0.1/jquery.pjax.min.js" defer></script>

    <!-- NProgress -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js" defer></script>

    <script defer>
    document.addEventListener("DOMContentLoaded", function() {
        $(document).pjax('a', '#pjax-container', { timeout: 2000 });

        $(document).on('pjax:start', function() {
            NProgress.start();
        });

        $(document).on('pjax:end', function() {
            NProgress.done();
        });
    });
    </script>
</head>
<body>

    @include('layouts.navigation')

    <!-- PJAX Container -->
    <div id="pjax-container">
        @yield('content')
    </div>

    @include('layouts.footer')

</body>
</html>
