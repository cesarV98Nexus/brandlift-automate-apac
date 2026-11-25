@props(['title', 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <x-stylesheet href="css/wpp-design-system.css" />
    <script>window.BL_TRANSLATIONS = @json((object) app('translator')->getLoader()->load(app()->getLocale(), '*', '*'));</script>
    <x-script src="js/shared/i18n.js" />
    {{ $head ?? '' }}
</head>
<body>
    {{ $slot }}
</body>
</html>
