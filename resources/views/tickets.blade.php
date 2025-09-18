<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Tickets de Servicio</title>
    <meta name="description" content="Panel de control para monitorear tickets de servicio en tiempo real">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-900 text-white">
    <livewire:ticket-dashboard />
    
    @livewireScripts
</body>
</html>
