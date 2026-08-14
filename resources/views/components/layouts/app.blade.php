<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        {{ $title ?? 'Dashboard' }}
        —
        {{ config('app.name') }}
    </title>

    @vite([
    'resources/css/app.css',
    'resources/js/app.js',
    ])
</head>

<body
    class="min-h-screen bg-white"
    x-data="{
        sidebarOpen: false,
        sidebarCollapsed: false
    }">
    <div class="min-h-screen">
        @include('partials.sidebar')

        <div
            class="min-h-screen transition-all duration-200"
            :class="sidebarCollapsed
                ? 'lg:pl-22'
                : 'lg:pl-63'">
            @include('partials.topbar')

            <main class="px-5 pb-12 pt-6 sm:px-7 lg:px-8">
                <div class="mx-auto max-w-375">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>

</html>