<section>
    <header>
        <h2 class="text-lg font-bold text-slate-900">Ubah kata sandi</h2>
        <p class="mt-1 text-sm leading-6 text-slate-600">Gunakan kata sandi yang kuat dan tidak digunakan di akun lain.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 grid gap-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata sandi saat ini</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm transition focus:border-slate-500 focus:ring-slate-500">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata sandi baru</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm transition focus:border-slate-500 focus:ring-slate-500">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi kata sandi baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm transition focus:border-slate-500 focus:ring-slate-500">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 pt-5">
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                Perbarui kata sandi
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm font-medium text-emerald-700" role="status">
                    Kata sandi berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
