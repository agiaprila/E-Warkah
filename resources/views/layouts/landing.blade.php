<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    {{-- semua head, style, tailwind config --}}
</head>
<body class="bg-cream text-text-dark min-h-screen overflow-x-hidden">

    @include('landing.partials.navbar')

    @yield('pages')

    @include('landing.partials.scripts')
</body>
</html>