<x-layouts::auth title="Daftar" lang="id">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-[#161614] dark:text-[#F5F4F0]">
                Buat Akun Baru
            </h1>
            <p class="text-sm leading-relaxed text-[#575651] dark:text-[#B2B0A8]">
                Daftar cukup dengan email, password, dan konfirmasi password.
            </p>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-lg border border-[#0F5C4D]/30 bg-[#EEF7F4] px-4 py-3 text-sm font-medium text-[#0F5C4D] dark:border-[#4DB69E]/40 dark:bg-[#132924] dark:text-[#4DB69E]">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5" data-auth-form>
            @csrf

            <div class="auth-field flex flex-col gap-1.5">
                <label for="email" class="text-sm font-medium text-[#161614] dark:text-[#F5F4F0]">
                    Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    spellcheck="false"
                    autocapitalize="none"
                    autocorrect="off"
                    enterkeyhint="next"
                    placeholder="nama@domain.com"
                    data-error="register-email-error"
                    data-msg-required="Email wajib diisi."
                    data-msg-type="Masukkan format email yang valid, contoh: nama@domain.com."
                    @if ($errors->has('email'))
                        aria-invalid="true"
                        aria-describedby="register-email-error"
                        data-server-invalid="true"
                    @else
                        aria-invalid="false"
                    @endif
                    class="auth-input w-full rounded-lg border border-[#6E6C66] bg-white px-3.5 py-2.5 text-[#161614] placeholder-[#575651] transition-colors dark:border-[#8A8880] dark:bg-[#111210] dark:text-[#F5F4F0] dark:placeholder-[#B2B0A8]"
                >
                <p
                    id="register-email-error"
                    class="auth-field-error text-sm font-medium text-[#B42318] dark:text-[#FCA5A5]"
                    @if ($errors->has('email')) data-server-error="true" @endif
                >
                    <svg aria-hidden="true" class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <span data-error-text>@error('email'){{ $message }}@enderror</span>
                </p>
            </div>

            <div class="auth-field flex flex-col gap-1.5">
                <label for="password" class="text-sm font-medium text-[#161614] dark:text-[#F5F4F0]">
                    Password
                </label>
                <span id="password-hint" class="text-xs text-[#575651] dark:text-[#B2B0A8]">
                    Minimal 8 karakter.
                </span>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        enterkeyhint="next"
                        placeholder="Buat password"
                        data-error="register-password-error"
                        data-msg-required="Password wajib diisi."
                        data-msg-minlength="Password minimal 8 karakter."
                        aria-describedby="password-hint{{ $errors->has('password') ? ' register-password-error' : '' }}"
                        @if ($errors->has('password'))
                            aria-invalid="true"
                            data-server-invalid="true"
                        @else
                            aria-invalid="false"
                        @endif
                        class="auth-input w-full rounded-lg border border-[#6E6C66] bg-white py-2.5 ps-3.5 pe-12 text-[#161614] placeholder-[#575651] transition-colors dark:border-[#8A8880] dark:bg-[#111210] dark:text-[#F5F4F0] dark:placeholder-[#B2B0A8]"
                    >
                    <button
                        type="button"
                        data-password-toggle
                        aria-controls="password"
                        aria-pressed="false"
                        aria-label="Tampilkan password"
                        class="absolute inset-y-0 end-0 flex min-w-11 items-center justify-center rounded-e-lg text-[#575651] hover:text-[#161614] dark:text-[#B2B0A8] dark:hover:text-[#F5F4F0]"
                    >
                        <svg data-icon-show aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg data-icon-hide aria-hidden="true" class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.83 2.83M9.88 5.09A9.77 9.77 0 0 1 12 4.88c6 0 9.75 7.12 9.75 7.12a16.8 16.8 0 0 1-3.16 4.19M6.61 6.61A16.87 16.87 0 0 0 2.25 12s3.75 7.12 9.75 7.12a9.8 9.8 0 0 0 4.3-.98" />
                        </svg>
                    </button>
                </div>
                <p
                    id="register-password-error"
                    class="auth-field-error text-sm font-medium text-[#B42318] dark:text-[#FCA5A5]"
                    @if ($errors->has('password')) data-server-error="true" @endif
                >
                    <svg aria-hidden="true" class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <span data-error-text>@error('password'){{ $message }}@enderror</span>
                </p>
            </div>

            <div class="auth-field flex flex-col gap-1.5">
                <label for="password_confirmation" class="text-sm font-medium text-[#161614] dark:text-[#F5F4F0]">
                    Ulangi Password
                </label>
                <div class="relative">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        enterkeyhint="done"
                        placeholder="Ketik ulang password"
                        data-match-field="password"
                        data-error="register-confirm-error"
                        data-msg-required="Konfirmasi password wajib diisi."
                        data-msg-minlength="Password minimal 8 karakter."
                        data-msg-mismatch="Ulangi password harus sama dengan password."
                        @if ($errors->has('password_confirmation'))
                            aria-invalid="true"
                            aria-describedby="register-confirm-error"
                            data-server-invalid="true"
                        @else
                            aria-invalid="false"
                        @endif
                        class="auth-input w-full rounded-lg border border-[#6E6C66] bg-white py-2.5 ps-3.5 pe-12 text-[#161614] placeholder-[#575651] transition-colors dark:border-[#8A8880] dark:bg-[#111210] dark:text-[#F5F4F0] dark:placeholder-[#B2B0A8]"
                    >
                    <button
                        type="button"
                        data-password-toggle
                        aria-controls="password_confirmation"
                        aria-pressed="false"
                        aria-label="Tampilkan konfirmasi password"
                        class="absolute inset-y-0 end-0 flex min-w-11 items-center justify-center rounded-e-lg text-[#575651] hover:text-[#161614] dark:text-[#B2B0A8] dark:hover:text-[#F5F4F0]"
                    >
                        <svg data-icon-show aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg data-icon-hide aria-hidden="true" class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.83 2.83M9.88 5.09A9.77 9.77 0 0 1 12 4.88c6 0 9.75 7.12 9.75 7.12a16.8 16.8 0 0 1-3.16 4.19M6.61 6.61A16.87 16.87 0 0 0 2.25 12s3.75 7.12 9.75 7.12a9.8 9.8 0 0 0 4.3-.98" />
                        </svg>
                    </button>
                </div>
                <p
                    id="register-confirm-error"
                    class="auth-field-error text-sm font-medium text-[#B42318] dark:text-[#FCA5A5]"
                    @if ($errors->has('password_confirmation')) data-server-error="true" @endif
                >
                    <svg aria-hidden="true" class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <span data-error-text>@error('password_confirmation'){{ $message }}@enderror</span>
                </p>
            </div>

            <button
                type="submit"
                data-test="register-user-button"
                data-loading-label="Mendaftar..."
                class="mt-1 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#0F5C4D] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0B463B] active:bg-[#093930] disabled:opacity-60 dark:bg-[#4DB69E] dark:text-[#111210] dark:hover:bg-[#3EA58E]"
            >
                Daftar
            </button>
        </form>

        <div class="border-t border-[#E5E3DC] pt-4 text-center text-sm text-[#575651] dark:border-[#2E302C] dark:text-[#B2B0A8]">
            Sudah punya akun?
            <a
                href="{{ route('login') }}"
                class="inline-flex min-h-11 items-center px-1.5 font-semibold text-[#0F5C4D] underline underline-offset-4 hover:text-[#0B463B] dark:text-[#4DB69E] dark:hover:text-[#7AD1BC]"
                wire:navigate
            >
                Masuk
            </a>
        </div>
    </div>
</x-layouts::auth>
