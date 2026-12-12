@extends('layouts.admin')

@section('page_title', 'Operators & Roles')
@section('breadcrumbs', 'Admin / Operators & Roles')

@section('content')
    <div class="space-y-6">
        <!-- Compact 1-Row Toolbar -->
        <div class="flex flex-col gap-3 border-b border-edge pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2.5">
                <p class="text-xs text-copy-sub">Manage operators, credentials, and access permissions.</p>
                <span class="inline-flex items-center rounded-full border border-edge bg-panel-alt px-2.5 py-0.5 text-xs font-semibold text-copy-sub tabular-nums">
                    {{ count($staffMembers) }} Members
                </span>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <button type="button" onclick="document.getElementById('add_staff_modal').showModal()"
                    class="inline-flex items-center gap-2 rounded-lg bg-accent-red px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add operator
                </button>
            </div>
        </div>

        @php
            $activeCount = collect($staffMembers)->where('status', 'Active')->count();
            $onlineCount = collect($staffMembers)->where('status', 'Online')->count();
            $offlineCount = collect($staffMembers)->where('status', 'Offline')->count();
            $terminatedCount = collect($staffMembers)->where('status', 'Terminated')->count();
        @endphp

        <!-- Quick Metrics Overview -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- 1. Active -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ $activeCount }}</div>
                    <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">In Active Chats</div>
                </div>
            </div>

            <!-- 2. Online -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ $onlineCount }}</div>
                    <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Online Operators</div>
                </div>
            </div>

            <!-- 3. Offline -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ $offlineCount }}</div>
                    <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Offline Operators</div>
                </div>
            </div>

            <!-- 4. Terminated -->
            <div class="flex items-center gap-3.5 rounded-xl border border-edge bg-panel p-4 sm:p-5 transition-colors hover:border-edge-strong">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-edge bg-panel-alt text-copy-sub">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold tracking-tight text-copy tabular-nums leading-tight">{{ $terminatedCount }}</div>
                    <div class="mt-0.5 truncate text-[11px] font-semibold uppercase tracking-wider text-copy-muted">Terminated</div>
                </div>
            </div>
        </div>

        <!-- Team List Table Card -->
        <div class="overflow-hidden rounded-xl border border-edge bg-panel">
            <div class="flex items-center justify-between border-b border-edge p-5 sm:px-6">
                <div>
                    <h2 class="text-base font-semibold text-copy">Team Directory</h2>
                    <p class="mt-0.5 text-xs text-copy-muted">All operator accounts authorized under this company</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-edge bg-panel-alt/60 text-[11px] font-semibold uppercase tracking-wider text-copy-muted">
                            <th class="px-6 py-3">Member</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="team-table-body" class="divide-y divide-edge">
                        @forelse ($staffMembers as $staffMember)
                            @php
                                $staff = $staffMember['user'];
                                $status = $staffMember['status'];
                                $initials = strtoupper(substr($staff->name ?? 'U', 0, 2));
                                $isAdministrator = strcasecmp((string) $staff->role, 'Administrator') === 0;
                                $statusColor = match ($status) {
                                    'Active', 'Online' => 'var(--status-ok-text)',
                                    'Terminated' => 'var(--status-err-text)',
                                    default => null,
                                };
                            @endphp
                            <tr class="transition-colors hover:bg-panel-alt/60">
                                <td class="px-6 py-3.5 font-semibold text-copy">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-edge-strong bg-panel-alt text-xs font-semibold text-copy-sub">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <span class="block font-semibold text-copy">{{ $staff->name }}</span>
                                            <span class="block text-xs font-normal text-copy-muted sm:hidden">{{ $staff->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 font-mono text-xs text-copy-sub">{{ $staff->email }}</td>
                                <td class="px-6 py-3.5">
                                    @if ($isAdministrator)
                                        <span class="text-xs font-semibold text-accent-red">
                                            {{ $staff->role }}
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-copy-sub">
                                            {{ $staff->role }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5">
                                    @if ($statusColor)
                                        <span class="text-xs font-semibold" style="color: {{ $statusColor }};">
                                            {{ $status }}
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-copy-muted">
                                            {{ $status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button"
                                            class="inline-flex items-center gap-1 rounded-lg border border-edge bg-panel-alt px-3 py-1.5 text-xs font-semibold text-copy transition-colors hover:border-edge-strong hover:bg-panel-hover"
                                            data-edit-staff
                                            data-id="{{ $staff->id }}"
                                            data-name="{{ $staff->name }}"
                                            data-email="{{ $staff->email }}"
                                            data-role="{{ $staff->role }}">
                                            Edit
                                        </button>
                                        @if ($status === 'Terminated')
                                            <form method="POST" action="{{ route('admin.staff.restore', $staff->id) }}" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 rounded-lg border px-3 py-1.5 text-xs font-semibold transition-opacity hover:opacity-85"
                                                    style="background-color: var(--status-ok-bg); border-color: var(--status-ok-border); color: var(--status-ok-text);">
                                                    Restore
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.staff.destroy', $staff->id) }}" onsubmit="return confirm('Terminate this operator?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 rounded-lg border px-3 py-1.5 text-xs font-semibold transition-opacity hover:opacity-85"
                                                    style="background-color: var(--status-err-bg); border-color: var(--status-err-border); color: var(--status-err-text);">
                                                    Terminate
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-copy-muted">
                                    <svg class="mx-auto mb-2 h-8 w-8 text-copy-faint" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <p class="text-xs font-semibold text-copy">No operators found</p>
                                    <p class="mt-0.5 text-[11px] text-copy-muted">Click "Add operator" to authorize a new user.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Operator Modal -->
    <dialog id="add_staff_modal" class="modal bg-black/60 backdrop-blur-xs">
        <div class="modal-box relative max-w-md rounded-xl border border-edge bg-panel p-6 text-left shadow-xl">
            <div class="flex items-center justify-between border-b border-edge pb-4">
                <div>
                    <h3 class="text-base font-semibold text-copy">Add Operator</h3>
                    <p class="mt-0.5 text-xs text-copy-muted">Create an operator account for your team</p>
                </div>
                <button type="button" onclick="document.getElementById('add_staff_modal').close()" class="rounded-lg p-1.5 text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy" aria-label="Close modal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="add-staff-form" class="space-y-4 pt-4" method="POST" action="{{ route('admin.staff.store') }}">
                @csrf
                <input type="hidden" name="form_context" value="add_staff">
                @if ($errors->any())
                    <div class="rounded-xl border p-3 text-xs font-semibold"
                        style="background-color: var(--status-err-bg); border-color: var(--status-err-border); color: var(--status-err-text);">
                        Please correct the errors below.
                    </div>
                @endif

                <div>
                    <label for="staff-name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Full Name</label>
                    <input type="text" id="staff-name" name="name" value="{{ old('name') }}" required placeholder="e.g. Maria D."
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none">
                    @error('name')
                        <span class="mt-1 block text-xs" style="color: var(--status-err-text);">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="staff-email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Email Address</label>
                    <input type="email" id="staff-email" name="email" value="{{ old('email') }}" required placeholder="e.g. maria.d@dariv.com"
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none">
                    @error('email')
                        <span class="mt-1 block text-xs" style="color: var(--status-err-text);">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="staff-password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Account Password</label>
                    <input type="password" id="staff-password" name="password" required placeholder="••••••••"
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none">
                    @error('password')
                        <span class="mt-1 block text-xs" style="color: var(--status-err-text);">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="staff-password-confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Confirm Password</label>
                    <input type="password" id="staff-password-confirmation" name="password_confirmation" required placeholder="••••••••"
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none">
                </div>

                <div>
                    <label for="staff-role" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Role</label>
                    <select id="staff-role" name="role" required class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy transition focus:border-accent-red focus:outline-none">
                        <option value="" disabled @selected(! old('role'))>Select Role...</option>
                        <option value="Administrator" @selected(old('role') === 'Administrator')>Administrator</option>
                        <option value="Staff" @selected(old('role') === 'Staff')>Staff</option>
                        <option value="Lead Operator" @selected(old('role') === 'Lead Operator')>Lead Operator</option>
                    </select>
                    @error('role')
                        <span class="mt-1 block text-xs" style="color: var(--status-err-text);">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-edge pt-4">
                    <button type="button" onclick="document.getElementById('add_staff_modal').close()"
                        class="rounded-lg border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-sub transition-colors hover:border-edge-strong hover:text-copy">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-accent-red px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                        Add Operator
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- Edit Operator Modal -->
    <dialog id="edit_staff_modal" class="modal bg-black/60 backdrop-blur-xs">
        <div class="modal-box relative max-w-md rounded-xl border border-edge bg-panel p-6 text-left shadow-xl">
            <div class="flex items-center justify-between border-b border-edge pb-4">
                <div>
                    <h3 class="text-base font-semibold text-copy">Edit Operator</h3>
                    <p class="mt-0.5 text-xs text-copy-muted">Update account details and access permissions</p>
                </div>
                <button type="button" onclick="document.getElementById('edit_staff_modal').close()" class="rounded-lg p-1.5 text-copy-muted transition-colors hover:bg-panel-alt hover:text-copy" aria-label="Close modal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-staff-form" class="space-y-4 pt-4" method="POST">
                @csrf
                @method('PATCH')
                <div>
                    <label for="edit-staff-name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Full Name</label>
                    <input type="text" id="edit-staff-name" name="name" required
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy transition focus:border-accent-red focus:outline-none">
                </div>
                <div>
                    <label for="edit-staff-email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Email Address</label>
                    <input type="email" id="edit-staff-email" name="email" required
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy transition focus:border-accent-red focus:outline-none">
                </div>
                <div>
                    <label for="edit-staff-password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">New Password</label>
                    <input type="password" id="edit-staff-password" name="password" placeholder="Leave blank to keep current password"
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy placeholder:text-copy-muted transition focus:border-accent-red focus:outline-none">
                </div>
                <div>
                    <label for="edit-staff-role" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-copy-sub">Role</label>
                    <select id="edit-staff-role" name="role" required
                        class="w-full rounded-lg border border-edge bg-panel-alt px-3.5 py-2.5 text-sm text-copy transition focus:border-accent-red focus:outline-none">
                        <option value="Administrator">Administrator</option>
                        <option value="Staff">Staff</option>
                        <option value="Lead Operator">Lead Operator</option>
                        <option value="agent">agent</option>
                    </select>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-edge pt-4">
                    <button type="button" onclick="document.getElementById('edit_staff_modal').close()"
                        class="rounded-lg border border-edge bg-panel-alt px-4 py-2 text-xs font-semibold text-copy-sub transition-colors hover:border-edge-strong hover:text-copy">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-accent-red px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-accent-red-hover">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        document.querySelectorAll('[data-edit-staff]').forEach((button) => {
            button.addEventListener('click', () => {
                const form = document.getElementById('edit-staff-form');
                form.action = `/admin/staff/${button.dataset.id}`;
                document.getElementById('edit-staff-name').value = button.dataset.name;
                document.getElementById('edit-staff-email').value = button.dataset.email;
                document.getElementById('edit-staff-role').value = button.dataset.role;
                document.getElementById('edit-staff-password').value = '';
                document.getElementById('edit_staff_modal').showModal();
            });
        });
    </script>

    @if ($errors->any() && old('form_context') === 'add_staff')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('add_staff_modal').showModal();
            });
        </script>
    @endif
@endsection
