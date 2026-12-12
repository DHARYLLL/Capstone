{{-- filepath: resources/views/admin/settings.blade.php --}}
@extends('layouts.admin')

@section('page_title', 'Account Settings')
@section('breadcrumbs', 'Admin / Settings')

@section('content')
    @php
        $user = auth()->user();
        $userName = $user?->name ?? session('user_name', 'Admin User');
        $userEmail = $user?->email ?? session('user_email', 'admin@dariv.com');
        $userRole = session('user_role', 'Administrator');
        $userInitials = strtoupper(substr($userName, 0, 2));
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">

        <!-- Compact 1-Line Toolbar -->
        <div class="flex flex-col justify-between gap-3 border-b border-edge pb-4 sm:flex-row sm:items-center">
            <p class="text-xs text-copy-sub">Manage your personal profile information and login security credentials.</p>
            <div class="flex shrink-0 items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-accent-red-border bg-accent-red-soft px-2.5 py-0.5 text-xs font-semibold text-accent-red">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ $userRole }}
                </span>
            </div>
        </div>

        <!-- Alerts -->
        @if (session('profile_success'))
            <div class="flex items-center gap-3 rounded-xl border p-4 text-xs font-semibold"
                style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-current/25">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('profile_success') }}</span>
            </div>
        @endif

        @if (session('password_success'))
            <div class="flex items-center gap-3 rounded-xl border p-4 text-xs font-semibold"
                style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-current/25">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('password_success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-xl border p-4 text-xs font-semibold"
                style="background-color: var(--status-err-bg); border-color: var(--status-err-border); color: var(--status-err-text);">
                <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-current/25">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 8.25h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold">Please correct the following errors:</div>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- CARD 1: Profile Information -->
        <div class="rounded-xl border border-edge bg-panel p-6 sm:p-7">
            <div class="flex items-center gap-3 border-b border-edge pb-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge-strong bg-panel-alt text-sm font-semibold text-copy">
                    {{ $userInitials }}
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-copy">Profile Details</h2>
                    <p class="text-xs text-copy-muted">Update your display name and registered email address.</p>
                </div>
            </div>

            <form action="{{ route('admin.settings.profile.update') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-copy-sub">
                            Full Name <span class="text-accent-red">*</span>
                        </label>
                        <input type="text" id="name" name="name" required value="{{ old('name', $userName) }}"
                            class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none @error('name') border-accent-red @enderror">
                        @error('name')
                            <p class="mt-1 text-[11px] font-semibold" style="color: var(--status-err-text);">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-copy-sub">
                            Email Address <span class="text-accent-red">*</span>
                        </label>
                        <input type="email" id="email" name="email" required value="{{ old('email', $userEmail) }}"
                            class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none @error('email') border-accent-red @enderror">
                        @error('email')
                            <p class="mt-1 text-[11px] font-semibold" style="color: var(--status-err-text);">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-accent-red px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Save Profile Changes</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- CARD 2: Security & Change Password -->
        <div class="rounded-xl border border-edge bg-panel p-6 sm:p-7">
            <div class="flex items-center gap-3 border-b border-edge pb-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-copy">Security &amp; Password</h2>
                    <p class="text-xs text-copy-muted">Ensure your account is using a long, random password to stay secure.</p>
                </div>
            </div>

            <form action="{{ route('admin.settings.password.update') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <!-- Current Password -->
                <div>
                    <label for="current_password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-copy-sub">
                        Current Password <span class="text-accent-red">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required placeholder="Enter current password"
                            class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 pr-10 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none @error('current_password') border-accent-red @enderror">
                        <button type="button" onclick="togglePasswordVisibility('current_password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-copy-muted transition-colors hover:text-copy" aria-label="Toggle current password visibility">
                            <svg class="eye-icon h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-1 text-[11px] font-semibold" style="color: var(--status-err-text);">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password and Confirmation -->
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-copy-sub">
                            New Password <span class="text-accent-red">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required placeholder="Minimum 8 characters" oninput="evaluatePasswordStrength(this.value)"
                                class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 pr-10 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none @error('password') border-accent-red @enderror">
                            <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-copy-muted transition-colors hover:text-copy" aria-label="Toggle new password visibility">
                                <svg class="eye-icon h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-[11px] font-semibold" style="color: var(--status-err-text);">{{ $message }}</p>
                        @enderror

                        <!-- Live Strength Meter -->
                        <div class="mt-2.5 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="font-medium text-copy-muted">Strength:</span>
                                <span id="strength-label" class="font-semibold text-copy-muted">None</span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full border border-edge bg-panel-alt">
                                <div id="strength-bar" class="h-full w-0 rounded-full bg-edge-strong transition-all duration-300"></div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-copy-sub">
                            Confirm New Password <span class="text-accent-red">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repeat new password" oninput="checkPasswordMatch()"
                                class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 pr-10 text-xs text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-copy-muted transition-colors hover:text-copy" aria-label="Toggle password confirmation visibility">
                                <svg class="eye-icon h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                        <p id="match-feedback" class="mt-1.5 hidden text-[11px] font-semibold"></p>
                    </div>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-accent-red px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span>Update Password</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        // Toggle Password Visibility
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const icon = btn.querySelector('.eye-icon');
            if (icon) {
                if (isPassword) {
                    icon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    `;
                    btn.classList.add('text-accent-red');
                } else {
                    icon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    `;
                    btn.classList.remove('text-accent-red');
                }
            }
        }

        // Live Password Strength Meter
        function evaluatePasswordStrength(password) {
            const bar = document.getElementById('strength-bar');
            const label = document.getElementById('strength-label');
            if (!bar || !label) return;

            if (!password) {
                bar.style.width = '0%';
                bar.style.backgroundColor = '';
                bar.className = 'h-full w-0 rounded-full bg-edge-strong transition-all duration-300';
                label.textContent = 'None';
                label.style.color = '';
                label.className = 'font-semibold text-copy-muted';
                return;
            }

            let score = 0;
            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            if (score <= 1) {
                bar.style.width = '25%';
                bar.className = 'h-full rounded-full transition-all duration-300';
                bar.style.backgroundColor = 'var(--status-err-text)';
                label.textContent = 'Weak';
                label.className = 'font-semibold';
                label.style.color = 'var(--status-err-text)';
            } else if (score === 2 || score === 3) {
                bar.style.width = '55%';
                bar.className = 'h-full rounded-full transition-all duration-300';
                bar.style.backgroundColor = 'var(--status-warn-text)';
                label.textContent = 'Medium';
                label.className = 'font-semibold';
                label.style.color = 'var(--status-warn-text)';
            } else if (score >= 4) {
                bar.style.width = '100%';
                bar.className = 'h-full rounded-full transition-all duration-300';
                bar.style.backgroundColor = 'var(--status-ok-text)';
                label.textContent = 'Strong';
                label.className = 'font-semibold';
                label.style.color = 'var(--status-ok-text)';
            }

            checkPasswordMatch();
        }

        // Check password confirmation match
        function checkPasswordMatch() {
            const pass = document.getElementById('password')?.value || '';
            const confirm = document.getElementById('password_confirmation')?.value || '';
            const feedback = document.getElementById('match-feedback');
            if (!feedback) return;

            if (!confirm) {
                feedback.classList.add('hidden');
                return;
            }

            feedback.classList.remove('hidden');
            if (pass === confirm) {
                feedback.textContent = '✓ Passwords match';
                feedback.className = 'mt-1.5 text-[11px] font-semibold';
                feedback.style.color = 'var(--status-ok-text)';
            } else {
                feedback.textContent = '✕ Passwords do not match yet';
                feedback.className = 'mt-1.5 text-[11px] font-semibold';
                feedback.style.color = 'var(--status-err-text)';
            }
        }
    </script>
@endsection
