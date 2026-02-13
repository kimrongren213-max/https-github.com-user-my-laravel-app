<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'COSMITECS')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none;  scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-100 h-screen flex overflow-hidden">

    <aside class="w-64 bg-gradient-to-b from-[#0f172a] to-[#020617] text-gray-300 flex flex-col transition-all duration-300">
        <div class="h-16 flex items-center px-6 text-xl font-bold text-blue-400 border-b border-white/10">
            🌸 COSMETICS
        </div>

        <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto no-scrollbar">
            
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center px-4 py-3 mb-4 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20 transition-colors">
                <span class="mr-3 text-lg">🏠</span>
                View Shop
            </a>
            
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">📊</span>
                Dashboard
            </a>

            <a href="{{ route('pos.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('pos.*') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">🛒</span>
                POS System
            </a>

            <a href="{{ route('products.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">📦</span>
                Products
            </a>
            <!-- <a href="{{ route('members.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('members.*') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">👤</span>
                Members
            </a> -->

            <a href="{{ route('employees.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('employees.*') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">👥</span>
                Employees
            </a>

            {{-- ✅ UPDATED: Changed from reports.members to reports.index --}}
            <a href="{{ route('reports.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">📈</span>
                Reports
            </a>

            <a href="{{ route('settings.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white shadow' : 'hover:bg-white/10' }}">
                <span class="mr-3 text-lg">⚙️</span>
                Settings
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-2 rounded-lg hover:bg-red-500/20 text-red-400 transition-colors">
                    <span class="mr-2">🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">

        <header class="h-16 bg-white shadow flex items-center justify-between px-6 z-10">
            <h1 class="font-semibold text-gray-800 text-lg">@yield('page-title', 'Dashboard Overview')</h1>
            
            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <div class="font-medium text-gray-800">{{ Auth::user()->name ?? 'Admin User' }}</div>
                    <div class="text-xs text-gray-500">Manager</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-pink-500 to-rose-500 text-white flex items-center justify-center font-bold shadow-lg">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>