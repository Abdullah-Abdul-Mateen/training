<!doctype html>
<html lang="en">

<head>
    @include('partials.styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        @include('partials.header')

        @include('partials.side-bar')

        <main class="app-main">
            <div class="app-content">

                @yield('content')

            </div>
        </main>

        @include('partials.footer')
        
    </div>

    @include('partials.scripts')

</body>

</html>
