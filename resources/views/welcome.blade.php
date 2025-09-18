<!DOCTYPE html>
<html>
<head>
    <title>SSP | Informática</title>    
    <link rel="icon" href="{{ asset('images/Estrella.png') }}">
    @livewireStyles
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <livewire:landing />
    @livewireScripts
    @if (request()->is('ruta-donde-necesitas-alpinejs'))
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif
</body>
</html>
