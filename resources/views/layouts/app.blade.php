<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SIPANDU') }} @yield('title')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            body { font-family: ui-sans-serif, system-ui, sans-serif; }
        </style>
    @endif
</head>
<body class="h-dvh overflow-hidden bg-slate-100 font-sans text-slate-900">
    @php
        $hasSidebar = auth()->check();
    @endphp

    @if ($hasSidebar)
        <div class="flex h-dvh overflow-hidden">
            <div id="sidebar-backdrop"
                 class="fixed inset-0 z-30 hidden bg-gray-900/50 lg:hidden"
                 data-sidebar-close></div>

            @include('layouts.partials.sidebar')

            <div class="flex h-dvh min-w-0 flex-1 flex-col overflow-hidden">
                {{-- Topbar untuk layar kecil (< 1024px) --}}
                <header class="flex h-14 shrink-0 items-center justify-between border-b border-gray-200 bg-white px-4 lg:hidden">
                    <div class="flex items-center gap-3">
                        <button type="button"
                                data-sidebar-open
                                class="rounded-lg p-2 text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-teal-500"
                                aria-label="Buka menu navigasi"
                                aria-controls="sidebar"
                                aria-expanded="false">
                            <x-puskesmas.icon name="menu" class="h-5 w-5" />
                        </button>
                        <span class="text-base font-bold text-teal-800">SIPANDU</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-600">{{ auth()->user()->name }}</span>
                    </div>
                </header>

                <main class="relative mx-auto w-full min-h-0 min-w-0 max-w-7xl flex-1 overflow-y-auto overscroll-contain px-4 pb-6 pt-6 lg:px-8 lg:py-6">
                    @include('layouts.partials.flash')
                    @isset($header)
                        <div class="mb-6 border-b border-gray-200 pb-4">
                            {{ $header }}
                        </div>
                    @endisset
                    @yield('content')
                    {{ $slot ?? '' }}
                </main>
            </div>
        </div>
    @else
        <main class="mx-auto h-dvh max-w-7xl overflow-y-auto px-4 py-6 sm:px-6 lg:px-8">
            @include('layouts.partials.flash')
            @isset($header)
                <div class="mb-6 border-b border-gray-200 pb-4">
                    {{ $header }}
                </div>
            @endisset
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    @endif
</body>
</html>
