@extends('layouts.store')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-2xl font-bold text-white shadow-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Akun Saya</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Profil</h1>
                    <p class="mt-1 text-sm text-slate-600">Kelola informasi dan keamanan akun RumaHome Anda.</p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke toko
            </a>
        </div>

        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <p class="text-sm font-medium text-slate-500">Sedang masuk sebagai</p>
                <p class="mt-1 text-lg font-bold text-slate-900">{{ $user->name }}</p>
                <p class="text-sm text-slate-600">{{ $user->email }}</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Akun aktif
            </span>
        </div>

        <div class="grid gap-6">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Informasi akun</p>
                </div>
                <div class="p-5 sm:p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Keamanan</p>
                </div>
                <div class="p-5 sm:p-6">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-rose-200 bg-white shadow-sm">
                <div class="border-b border-rose-100 px-5 py-4 sm:px-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-rose-700">Zona berbahaya</p>
                </div>
                <div class="p-5 sm:p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>
@endsection
