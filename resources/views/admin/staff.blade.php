@extends('layouts.admin')

@section('page_title', 'Staff & Roles')
@section('breadcrumbs', 'Admin / Staff & Roles')

@section('content')
    <div class="space-y-6">
        <!-- Minimal Top Control Header -->
        <div class="flex flex-col gap-4 rounded-2xl border border-[#232934] bg-[#14181F] p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#D8210B] to-[#EE4E56] text-lg font-black text-white shadow-sm shadow-[#D8210B]/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-bold tracking-tight text-[#F0EDE8]">Staff &amp; Roles</h1>
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#D8210B]/10 border border-[#D8210B]/30 px-2.5 py-0.5 text-xs font-semibold text-[#EE4E56]">
                            {{ count($staffMembers) }} Members
                        </span>
                    </div>
                    <p class="text-xs font-medium text-[#6B7280]">Manage operators, credentials, and access permissions</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="document.getElementById('add_staff_modal').showModal()" 
                    class="inline-flex items-center gap-2 rounded-xl bg-[#D8210B] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#EE4E56] active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add staff member
                </button>
            </div>
        </div>

        @php
            $activeCount = collect($staffMembers)->where('status', 'Active')->count();
            $onlineCount = collect($staffMembers)->where('status', 'Online')->count();
            $offlineCount = collect($staffMembers)->where('status', 'Offline')->count();
            $terminatedCount = collect($staffMembers)->where('status', 'Terminated')->count();
        @endphp

        <!-- Quick Metrics Overview (Consistent horizontal KPI media-object layout) -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- 1. Active -->
            <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-emerald-500/60 text-emerald-400">
                    <span class="h-3 w-3 rounded-full bg-emerald-500 animate-pulse"></span>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ $activeCount }}</div>
                    <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">In Active Chats</div>
                </div>
            </div>

            <!-- 2. Online -->
            <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-blue-500/60 text-blue-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ $onlineCount }}</div>
                    <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Online Operators</div>
                </div>
            </div>

            <!-- 3. Offline -->
            <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#F2D742]/60 text-[#F2D742]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ $offlineCount }}</div>
                    <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Offline Staff</div>
                </div>
            </div>

            <!-- 4. Terminated -->
            <div class="flex items-center gap-3.5 rounded-2xl border border-[#232934] bg-[#14181F] p-4.5 sm:p-5 shadow-sm transition hover:border-[#2B313D]">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#D8210B]/60 text-[#EE4E56]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-black tracking-tight text-[#F0EDE8] leading-tight">{{ $terminatedCount }}</div>
                    <div class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mt-0.5 truncate">Terminated</div>
                </div>
            </div>
        </div>

        <!-- Team List Table Card -->
        <div class="rounded-2xl border border-[#232934] bg-[#14181F] p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4 border-b border-[#232934] pb-4">
                <div>
                    <h2 class="text-base font-bold text-[#F0EDE8]">Team Directory</h2>
                    <p class="text-xs text-[#6B7280] mt-0.5">All staff accounts authorized under this company</p>
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#232934]">
                <table class="table w-full text-left">
                    <thead>
                        <tr class="bg-[#1A1F29]/60 text-[#6B7280] border-b border-[#232934]">
                            <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider">Member</th>
                            <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider">Email</th>
                            <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider">Role</th>
                            <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider">Status</th>
                            <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="team-table-body" class="divide-y divide-[#232934] text-sm">
                        @forelse ($staffMembers as $staffMember)
                            @php
                                $staff = $staffMember['user'];
                                $status = $staffMember['status'];
                                $initials = strtoupper(substr($staff->name ?? 'U', 0, 2));
                                $statusBadge = match ($status) {
                                    'Active' => 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400',
                                    'Online' => 'bg-blue-500/10 border border-blue-500/30 text-blue-400',
                                    'Terminated' => 'bg-[#D8210B]/10 border border-[#D8210B]/30 text-[#EE4E56]',
                                    default => 'bg-[#1A1F29] border border-[#232934] text-[#9AA0AB]',
                                };
                                $statusDot = match ($status) {
                                    'Active' => 'bg-emerald-500 animate-pulse',
                                    'Online' => 'bg-blue-500',
                                    'Terminated' => 'bg-[#D8210B]',
                                    default => 'bg-[#6B7280]',
                                };
                            @endphp
                            <tr class="hover:bg-[#1A1F29]/70 transition">
                                <td class="py-3.5 px-4 font-bold text-[#F0EDE8]">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#D8210B]/20 border border-[#D8210B]/40 text-xs font-bold text-[#EE4E56]">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <span class="block font-bold text-[#F0EDE8]">{{ $staff->name }}</span>
                                            <span class="block text-xs font-normal text-[#6B7280] sm:hidden">{{ $staff->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-[#9AA0AB] font-mono text-xs">{{ $staff->email }}</td>
                                <td class="py-3.5 px-4 text-[#F0EDE8] font-medium">
                                    <span class="inline-flex items-center rounded-lg bg-[#1A1F29] border border-[#232934] px-2.5 py-1 text-xs font-semibold text-[#F0EDE8]">
                                        {{ $staff->role }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusBadge }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" 
                                            class="inline-flex items-center gap-1 rounded-xl border border-[#232934] bg-[#1A1F29] px-3 py-1.5 text-xs font-semibold text-[#F0EDE8] hover:border-[#D8210B] hover:text-[#EE4E56] transition"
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
                                                    class="inline-flex items-center gap-1 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-400 hover:bg-emerald-500/20 transition">
                                                    Restore
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.staff.destroy', $staff->id) }}" onsubmit="return confirm('Terminate this staff member?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="inline-flex items-center gap-1 rounded-xl border border-[#D8210B]/30 bg-[#D8210B]/10 px-3 py-1.5 text-xs font-semibold text-[#EE4E56] hover:bg-[#D8210B]/20 transition">
                                                    Terminate
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#6B7280]">
                                    <svg class="mx-auto h-8 w-8 text-[#6B7280]/60 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <p class="text-xs font-semibold text-[#F0EDE8]">No staff members found</p>
                                    <p class="text-[11px] text-[#6B7280] mt-0.5">Click "Add staff member" to authorize a new user.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Staff Member Modal -->
    <dialog id="add_staff_modal" class="modal bg-black/70 backdrop-blur-xs">
        <div class="modal-box bg-[#14181F] max-w-md rounded-2xl p-6 border border-[#232934] shadow-2xl relative text-left">
            <div class="flex items-center justify-between pb-4 border-b border-[#232934]">
                <div>
                    <h3 class="text-base font-bold text-[#F0EDE8]">Add Staff Member</h3>
                    <p class="text-xs text-[#6B7280] mt-0.5">Create a user account for your team</p>
                </div>
                <button type="button" onclick="document.getElementById('add_staff_modal').close()" class="rounded-xl p-1.5 text-[#6B7280] hover:bg-[#1A1F29] hover:text-[#F0EDE8] transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <form id="add-staff-form" class="space-y-4 pt-4" method="POST" action="{{ route('admin.staff.store') }}">
                @csrf
                <input type="hidden" name="form_context" value="add_staff">
                @if ($errors->any())
                    <div class="rounded-xl bg-[#D8210B]/10 border border-[#D8210B]/30 p-3 text-xs font-semibold text-[#EE4E56]">Please correct the errors below.</div>
                @endif

                <div>
                    <label for="staff-name" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Full Name</label>
                    <input type="text" id="staff-name" name="name" value="{{ old('name') }}" required placeholder="e.g. Maria D." 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] placeholder:text-[#6B7280] focus:border-[#D8210B] focus:outline-none transition">
                    @error('name')
                        <span class="text-xs text-[#EE4E56] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="staff-email" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Email Address</label>
                    <input type="email" id="staff-email" name="email" value="{{ old('email') }}" required placeholder="e.g. maria.d@dariv.com" 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] placeholder:text-[#6B7280] focus:border-[#D8210B] focus:outline-none transition">
                    @error('email')
                        <span class="text-xs text-[#EE4E56] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="staff-password" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Account Password</label>
                    <input type="password" id="staff-password" name="password" required placeholder="••••••••" 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] placeholder:text-[#6B7280] focus:border-[#D8210B] focus:outline-none transition">
                    @error('password')
                        <span class="text-xs text-[#EE4E56] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="staff-password-confirmation" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Confirm Password</label>
                    <input type="password" id="staff-password-confirmation" name="password_confirmation" required placeholder="••••••••"
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] placeholder:text-[#6B7280] focus:border-[#D8210B] focus:outline-none transition">
                </div>

                <div>
                    <label for="staff-role" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Role</label>
                    <select id="staff-role" name="role" required class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] focus:border-[#D8210B] focus:outline-none transition">
                        <option value="" disabled @selected(! old('role'))>Select Role...</option>
                        <option value="Administrator" @selected(old('role') === 'Administrator')>Administrator</option>
                        <option value="Staff" @selected(old('role') === 'Staff')>Staff</option>
                        <option value="Lead Operator" @selected(old('role') === 'Lead Operator')>Lead Operator</option>
                    </select>
                    @error('role')
                        <span class="text-xs text-[#EE4E56] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#232934]">
                    <button type="button" onclick="document.getElementById('add_staff_modal').close()" 
                        class="rounded-xl border border-[#232934] bg-[#1A1F29] px-4 py-2 text-xs font-semibold text-[#F0EDE8] hover:border-[#2B313D] transition">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="rounded-xl bg-[#D8210B] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#EE4E56]">
                        Add Staff
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- Edit Staff Member Modal -->
    <dialog id="edit_staff_modal" class="modal bg-black/70 backdrop-blur-xs">
        <div class="modal-box bg-[#14181F] max-w-md rounded-2xl p-6 border border-[#232934] shadow-2xl relative text-left">
            <div class="flex items-center justify-between pb-4 border-b border-[#232934]">
                <div>
                    <h3 class="text-base font-bold text-[#F0EDE8]">Edit Staff Member</h3>
                    <p class="text-xs text-[#6B7280] mt-0.5">Update account details and access permissions</p>
                </div>
                <button type="button" onclick="document.getElementById('edit_staff_modal').close()" class="rounded-xl p-1.5 text-[#6B7280] hover:bg-[#1A1F29] hover:text-[#F0EDE8] transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-staff-form" class="space-y-4 pt-4" method="POST">
                @csrf
                @method('PATCH')
                <div>
                    <label for="edit-staff-name" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Full Name</label>
                    <input type="text" id="edit-staff-name" name="name" required 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] focus:border-[#D8210B] focus:outline-none transition">
                </div>
                <div>
                    <label for="edit-staff-email" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Email Address</label>
                    <input type="email" id="edit-staff-email" name="email" required 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] focus:border-[#D8210B] focus:outline-none transition">
                </div>
                <div>
                    <label for="edit-staff-password" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">New Password</label>
                    <input type="password" id="edit-staff-password" name="password" placeholder="Leave blank to keep current password" 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] placeholder:text-[#6B7280] focus:border-[#D8210B] focus:outline-none transition">
                </div>
                <div>
                    <label for="edit-staff-role" class="block text-xs font-bold text-[#9AA0AB] mb-1.5 uppercase tracking-wide">Role</label>
                    <select id="edit-staff-role" name="role" required 
                        class="w-full rounded-xl border border-[#232934] bg-[#1A1F29] px-3.5 py-2.5 text-sm text-[#F0EDE8] focus:border-[#D8210B] focus:outline-none transition">
                        <option value="Administrator">Administrator</option>
                        <option value="Staff">Staff</option>
                        <option value="Lead Operator">Lead Operator</option>
                        <option value="agent">agent</option>
                    </select>
                </div>
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#232934]">
                    <button type="button" onclick="document.getElementById('edit_staff_modal').close()" 
                        class="rounded-xl border border-[#232934] bg-[#1A1F29] px-4 py-2 text-xs font-semibold text-[#F0EDE8] hover:border-[#2B313D] transition">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="rounded-xl bg-[#D8210B] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#EE4E56]">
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
