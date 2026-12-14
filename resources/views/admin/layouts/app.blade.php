<!doctype html>
<html lang="en" data-bs-theme="light">

@include('admin.layouts.head')

<body>

@include('admin.layouts.header')

@include('admin.layouts.sidebar')

<main class="page-content">
    @yield('content')
</main>

<div class="overlay btn-toggle-menu"></div>

@include('admin.layouts.switcher')

@include('admin.layouts.script')

@stack('scripts')

</body>
</html>
