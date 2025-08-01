<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Order Schedule') }}</title>
    <!-- Tailwind optional, remove if not using -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- HTMX -->
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
    <!-- Livewire styles  -->
     {{-- <livewire:styles />  --}}
    @vite('resources/css/app.css')
    @stack('head')
</head>
<body>
    <div class="flex flex-col min-h-screen">

        <!-- Header -->
        <header class="site-header">
            <nav>
                <a href="{{url('/')}}" class="site-title">
                    EPAL
                </a>
                <a href="{{ url('/') }}">
                    Schedule Dashboard
                </a>
            </nav>
        </header>

         <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            &copy; {{ date('Y') }} Order Management Schedule . All rights reserved.
        </footer>
    </div>

    @stack('scripts')
    @vite('resources/js/app.js')
    {{-- Livewire Scripts --}}
    {{-- <livewire:scripts />  --}}
</body>
</html>