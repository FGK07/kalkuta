<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', " KALKUTA - Jelajahi Keindahan & Budaya Tulungagung" )</title>
    @vite(['resources/css/app.css', 'resources/app/app.js'])
</head>
<body>
    <header class="w-full flex justify-center items-center">
        <x-navbar></x-navbar>
    </header>
    
    <main>
        @yield('content')
    </main>
    
</body>
</html> 