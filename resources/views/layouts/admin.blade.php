<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Pengelola - Pusat Karier & Alumni Nusantara')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-body text-on-surface" x-data="{ sidebarOpen: false }">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-surface focus:px-4 focus:py-2 focus:text-primary">
        Lewati ke konten
    </a>

    <div class="flex min-h-screen">
        <aside class="sticky top-0 hidden h-screen w-60 shrink-0 overflow-y-auto bg-primary p-gutter-lg text-on-primary lg:flex lg:flex-col">
            @include('admin._sidebar')
        </aside>

        <div class="fixed inset-0 z-40 bg-black/40 lg:hidden" x-show="sidebarOpen" x-cloak x-on:click="sidebarOpen = false" aria-hidden="true"></div>
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[85vw] flex-col overflow-y-auto bg-primary p-gutter-lg text-on-primary lg:hidden"
            x-show="sidebarOpen"
            x-cloak
            x-on:keydown.escape.window="sidebarOpen = false"
            aria-label="Menu admin seluler"
        >
            <div class="mb-gutter-md flex justify-end">
                <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-on-primary/30 text-on-primary" x-on:click="sidebarOpen = false" aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                </button>
            </div>
            @include('admin._sidebar')
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-gutter-md border-b border-outline-variant bg-surface/95 px-4 py-3 backdrop-blur lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2" aria-label="Dasbor Portal Pengelola">
                    <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">spa</span>
                    <span class="font-headline text-title-md text-primary">Portal Pengelola</span>
                </a>
                <button
                    type="button"
                    class="btn-icon"
                    x-on:click="sidebarOpen = true"
                    aria-label="Buka menu admin"
                    aria-controls="sidebar-admin"
                >
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">menu</span>
                </button>
            </header>

            <main id="konten" class="w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
                @if (session('status'))
                    <div class="mb-gutter-lg flex items-start gap-gutter-sm rounded-md border border-primary/20 bg-primary-container px-gutter-md py-3 text-body-sm text-primary" role="status">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-gutter-lg flex items-start gap-gutter-sm rounded-md border border-error/20 bg-accent-container px-gutter-md py-3 text-body-sm text-error" role="alert">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-gutter-lg rounded-md border border-error/20 bg-accent-container px-gutter-md py-3 text-body-sm text-error" role="alert">
                        <p class="font-semibold">Periksa kembali data yang diisi:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
