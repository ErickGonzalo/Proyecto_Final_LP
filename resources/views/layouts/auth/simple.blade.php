<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ToyBox - Acceso' }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-gradient-to-b from-[#006097] via-[#02436d] to-[#001d36] text-slate-800 antialiased flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md">
        <!-- White Container with Top Navy Header (Figma Match) -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-white/20">
            <!-- Navy Header with Centered ToyBox Logo -->
            <div class="bg-[#002447] py-6 px-4 flex items-center justify-center border-b border-sky-950">
                <a href="{{ route('home') }}" wire:navigate>
                    <x-toybox-logo size="md" variant="dark-header" />
                </a>
            </div>

            <!-- Card Body -->
            <div class="p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
