<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased dark:bg-neutral-950">
        <div class="flex flex-col h-screen">
            <!-- Navigation -->
            <nav class="bg-white dark:bg-stone-950 border-b dark:border-stone-800 shadow-sm">
                <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2" wire:navigate>
                        <x-app-logo-icon class="size-8 fill-current text-black dark:text-white" />
                        <span class="font-semibold text-lg">{{ config('app.name', 'Passport') }}</span>
                    </a>
                    <div class="flex items-center gap-4">
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="flex-1 overflow-auto">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
        @fluxScripts
    </body>
</html>