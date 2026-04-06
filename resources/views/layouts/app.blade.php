<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechVanguard - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body
    class="font-sans antialiased {{ auth()->user()->role === 'admin' ? 'bg-slate-950 text-slate-200' : 'bg-slate-50' }}">
    <div class="min-h-screen {{ auth()->user()->role === 'admin' ? 'flex' : '' }}">

        @if(auth()->user()->role === 'admin')
            <aside class="w-64 bg-slate-900 border-r border-slate-800 fixed h-full hidden lg:flex flex-col z-50 shadow-2xl">
                <div class="p-8 mb-6 flex items-center gap-3">
                    <div class="w-2 h-7 bg-blue-500 rounded-full shadow-[0_0_15px_rgba(59,130,246,0.6)]"></div>
                    <span class="text-2xl font-black text-white tracking-tight italic">Dashboard </span>
                </div>

                <nav class="flex-1 px-4 space-y-3 overflow-y-auto">
                    <x-nav-link-sidebar :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        <span class="text-base font-semibold">Tổng quan hệ thống</span>
                    </x-nav-link-sidebar>

                    <x-nav-link-sidebar :href="route('admin.users.list', ['role' => 'teacher'])"
                        :active="request()->routeIs('admin.users.list') && request('role') == 'teacher'">
                        <span class="text-base font-semibold">Quản lý Giáo viên</span>
                    </x-nav-link-sidebar>

                    <x-nav-link-sidebar :href="route('admin.users.list', ['role' => 'student'])"
                        :active="request()->routeIs('admin.users.list') && request('role') == 'student'">
                        <span class="text-base font-semibold">Quản lý Học sinh</span>
                    </x-nav-link-sidebar>
                    
                </nav>

                <div class="p-4 border-t border-slate-800 bg-slate-900/50">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all duration-300 text-sm font-bold uppercase tracking-widest border border-slate-800 hover:border-red-500/20 text-center">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 lg:ml-64 p-8 min-h-screen bg-slate-950">
                <div class="max-w-6xl mx-auto">
                    {{ $slot }}
                </div>
            </div>

        @else
            <div class="w-full">
                @include('layouts.navigation')

                @if (isset($header))
                    <header class="bg-white border-b border-slate-200">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        @endif

    </div>
</body>

</html>