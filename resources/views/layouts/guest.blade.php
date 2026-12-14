<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RumaHome') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-['Inter',sans-serif] text-slate-800 antialiased">
        @php
            $authContent = match (true) {
                request()->routeIs('login') => [
                    'title' => 'Selamat datang kembali',
                    'description' => 'Masuk ke akun Anda untuk melanjutkan berbelanja.',
                ],
                request()->routeIs('register') => [
                    'title' => 'Buat akun baru',
                    'description' => 'Daftar untuk menikmati pengalaman belanja yang lebih mudah.',
                ],
                request()->routeIs('password.request') => [
                    'title' => 'Lupa kata sandi?',
                    'description' => 'Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.',
                ],
                request()->routeIs('password.reset') => [
                    'title' => 'Atur ulang kata sandi',
                    'description' => 'Buat kata sandi baru untuk mengamankan akun Anda.',
                ],
                request()->routeIs('password.confirm') => [
                    'title' => 'Konfirmasi kata sandi',
                    'description' => 'Pastikan identitas Anda sebelum melanjutkan.',
                ],
                request()->routeIs('verification.notice') => [
                    'title' => 'Verifikasi email Anda',
                    'description' => 'Satu langkah lagi untuk mulai menggunakan akun RumaHome.',
                ],
                default => [
                    'title' => 'Akun RumaHome',
                    'description' => 'Masuk atau daftar untuk melanjutkan.',
                ],
            };
        @endphp

        <main class="min-h-screen lg:grid lg:grid-cols-[0.9fr_1.1fr]">
            <section class="relative hidden min-h-screen overflow-hidden bg-slate-900 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="pointer-events-none absolute -bottom-36 -right-36 h-96 w-96 rounded-full border-[32px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-20 -right-20 h-64 w-64 rounded-full border-[24px] border-white/5"></div>

                <a href="{{ url('/') }}" class="relative inline-flex w-fit rounded-xl bg-white p-2.5">
                    <img src="{{ asset('images/rumahome-logo.jpg') }}" alt="RumaHome — Furnitur & Dekorasi Rumah" class="h-auto w-64">
                </a>

                <div class="relative max-w-lg">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-300">Ruang nyaman, cerita indah</p>
                    <h2 class="text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">
                        Lengkapi rumah dengan sentuhan yang terasa seperti rumah.
                    </h2>
                    <p class="mt-5 max-w-md text-base leading-7 text-slate-300">
                        Temukan furnitur dan dekorasi pilihan untuk membuat setiap sudut rumah lebih berarti.
                    </p>
                </div>

                <p class="relative text-sm text-slate-400">&copy; {{ date('Y') }} RumaHome. Furnitur &amp; Dekorasi Rumah.</p>
            </section>

            <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8 lg:px-12">
                <div class="w-full max-w-md">
                    <a href="{{ url('/') }}" class="mb-8 flex justify-center lg:hidden">
                        <img src="{{ asset('images/rumahome-logo.jpg') }}" alt="RumaHome — Furnitur & Dekorasi Rumah" class="h-auto w-56">
                    </a>

                    <div class="auth-form rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-9">
                        <div class="mb-8">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">RumaHome account</p>
                            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $authContent['title'] }}</h1>
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ $authContent['description'] }}</p>
                        </div>

                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400 lg:hidden">&copy; {{ date('Y') }} RumaHome</p>
                </div>
            </section>
        </main>
    </body>
</html>
