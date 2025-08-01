<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100">

    <div class="flex flex-col md:flex-row h-screen" x-data="{isOpen: false}">

      {{-- Navbar-component --}}
     <x-navbar-component>
        
     </x-navbar-component>

      {{-- Header Component --}}
        <div class="flex-1 flex-col overflow-auto">
          <x-header>
            {{ $title }}
          </x-header>


        {{-- Main Component --}}
            <main class="p-4 sm:p-6 overflow-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>