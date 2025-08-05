<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <!-- Removed FontAwesome kit script to avoid CORS issues -->
</head>
<body class="bg-gray-100 text-gray-900 font-sans antialiased">
    <div id="app" class="flex flex-col min-h-screen">
        <!-- Top Navbar -->
        <header class="bg-white shadow-md flex items-center justify-between px-8 py-4">
            <div class="flex items-center gap-4">
                <div class="text-blue-700 text-3xl font-extrabold flex items-center gap-3">
                    <!-- SVG Ship Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l1.5 1.5m0 0L12 3m-7.5 8.5L12 21m0 0l7.5-7.5M12 21v-8.5" />
                    </svg>
                    <span>Voyage Manager</span>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <span class="text-gray-700 font-semibold">{{ auth()->user()->name ?? 'User' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold transition">Logout</button>
                </form>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            <!-- Sidebar -->
            <aside class="w-72 bg-gradient-to-b from-blue-900 to-blue-800 text-white p-8 space-y-10 shadow-lg flex flex-col">
                <nav class="space-y-4 flex-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG Tachometer Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-lg font-semibold">Dashboard</span>
                    </a>
                    <a href="{{ route('voyages.create') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('voyages.create') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG Plus Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="text-lg font-semibold">Create Voyage</span>
                    </a>
                    <a href="{{ route('voyages.index') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('voyages.*') && !request()->routeIs('voyages.create') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG Ship Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l1.5 1.5m0 0L12 3m-7.5 8.5L12 21m0 0l7.5-7.5M12 21v-8.5" />
                        </svg>
                        <span class="text-lg font-semibold">Voyages</span>
                    </a>
                    <a href="{{ route('crm.clients.index') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('crm.clients.*') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG Users Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m3-3.13a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="text-lg font-semibold">Clients</span>
                    </a>
                    <a href="{{ route('users.index') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('users.*') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG User Group Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m3-3.13a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="text-lg font-semibold">Drivers</span>
                    </a>
                    <a href="{{ route('vehicles.index') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('vehicles.*') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG Truck Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6a2 2 0 012-2h6m-3 8h3l4-8H9m0 0L7 9m2 8a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                        <span class="text-lg font-semibold">Vehicles</span>
                    </a>
                    <a href="{{ route('subcontractors.index') }}" class="flex items-center gap-4 py-3 px-5 rounded-lg {{ request()->routeIs('subcontractors.*') ? 'bg-blue-700 shadow-lg hover:bg-blue-800' : 'hover:bg-blue-600' }} transition">
                        <!-- SVG Building Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span class="text-lg font-semibold">Sous-traitants</span>
                    </a>
                </nav>
                <div class="text-center text-blue-300 text-sm select-none">
                    &copy; {{ date('Y') }} Voyage Manager
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-10 bg-white rounded-l-3xl shadow-lg overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
