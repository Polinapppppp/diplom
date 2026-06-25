<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <title>ФитТрекер - @yield('title', 'Главная')</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/logo.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" defer>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0" defer></script>
    <script src="{{ asset('assets/script/main.js') }}" defer></script>
</head>

<body>
    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')
</body>

</html>