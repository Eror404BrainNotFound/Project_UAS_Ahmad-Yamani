@extends('layouts.auth')

@section('title', 'Masuk - Pusat Karier & Alumni Nusantara')

@section('content')
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('beranda') }}" class="inline-flex flex-col items-center gap-1" aria-label="Pusat Karier & Alumni Nusantara — Beranda">
                <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">spa</span>
                    <span class="font-headline text-headline-sm tracking-tight text-primary">Nusantara</span>
                </span>
                <span class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Pusat Karier &amp; Alumni</span>
            </a>
            <h1 class="mt-6 font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Masuk Portal Pengelola</h1>
            <p class="mt-2 font-body text-body-md text-on-surface-variant">Gunakan akun admin atau editor yang diberikan pengelola.</p>
        </div>

        <div class="rounded-md border border-outline-variant bg-surface-container-low p-6 sm:p-8">
            @if (session('status'))
                <div class="mb-5 rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-sm text-primary" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5" novalidate>
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-body text-label-md text-on-surface">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                        class="field @error('email') border-error focus:border-error focus:ring-error @enderror"
                        placeholder="nama@portal.test"
                    >
                    @error('email')
                        <p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-body text-label-md text-on-surface">Kata sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="field @error('password') border-error focus:border-error focus:ring-error @enderror"
                        placeholder="Masukkan kata sandi"
                    >
                    @error('password')
                        <p class="font-body text-body-sm text-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn-primary w-full">Masuk</button>
            </form>
        </div>

        <p class="mt-6 text-center font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="text-primary hover:underline">Kembali ke beranda</a>
        </p>
    </div>
@endsection
