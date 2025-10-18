<?php
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Заметки' }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@livewireStyles
</head>
<body class="bg-gray-50 text-gray-900">

@include('partials.header')

<main class="container mx-auto mt-6 px-4">
    {{ $slot }}
</main>

@include('partials.footer')

@livewireScripts
</body>
</html>
