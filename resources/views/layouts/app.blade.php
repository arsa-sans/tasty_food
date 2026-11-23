<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="@yield('meta_keywords', 'resep masakan, kuliner, makanan lezat, inspirasi kuliner, resep tradisional, resep modern')">
    <meta name="description" content="@yield('meta_description', 'Tasty Food adalah platform kuliner yang menyediakan berbagai resep masakan lezat dan inspirasi kuliner untuk semua orang.')">
    <title>@yield('title', 'Tasty Food Platform Kuliner Makanan Lezat')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="font-[Poppins] antialiased">
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @yield('scripts')
</body>
</html>
