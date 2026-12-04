<!DOCTYPE html>
<html lang="en">

<head>
    @include('backend.layouts.partials.head')
    <title>{{ $cms_content['page_title'] ?? 'Dashboard' }} - {{ env('APP_NAME') }}</title>
</head>

<body class="sb-nav-fixed">
    @include('backend.layouts.partials.nav')
    <div id="layoutSidenav">
        @include('backend.layouts.partials.side-bar')
        <div id="layoutSidenav_content">
            <main>
                <div class="px-4 container-fluid">
                    @include('backend.layouts.partials.breadcrumb')
                    @yield('content')
                </div>
            </main>
            {{-- @include('backend.layouts.partials.footer') --}}
        </div>
    </div>
    @include('backend.layouts.partials.scripts')
</body>

</html>
