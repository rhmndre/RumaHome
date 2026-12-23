<section class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-lg font-bold text-rose-900">Hapus akun</h2>
        <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
            Menghapus akun akan menghapus data profil Anda secara permanen. Tindakan ini tidak dapat dibatalkan.
        </p>
    </div>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex shrink-0 items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2"
    >
        Hapus akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Konfirmasi penghapusan akun</h3>
                    <p class="mt-1 text-sm leading-6 text-slate-600">Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.</p>
                </div>
            </div>

            <div class="mt-6">
                <label for="delete_account_password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata sandi</label>
                <input id="delete_account_password" name="password" type="password" autocomplete="current-password" class="w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm transition focus:border-rose-500 focus:ring-rose-500">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                    Batal
                </button>
                <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                    Ya, hapus akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
