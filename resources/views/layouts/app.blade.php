
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Bento Kopi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F8F4] text-[#26382D]">

    @include('partials.header')

    <main class="min-h-[70vh] px-4 py-8 sm:px-8 lg:px-12">
        <div class="mx-auto w-full max-w-7xl">
            @yield('content')
        </div>
    </main>

    @include('partials.footer')

    @stack('scripts')

</body>
</html>
