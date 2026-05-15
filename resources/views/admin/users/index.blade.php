<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight"
                style="font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;">
                {{ __('Manage Users') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    ← Dashboard
                </a>
                <a href="{{ route('admin.users.pending') }}"
                   class="text-sm bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                    Pending Users
                </a>
            </div>
        </div>
    </x-slot>

    {{-- ── Global font to match dashboard ── --}}
    <style>
        body, .users-panel, .users-panel * {
            font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, sans-serif !important;
        }
        .reason-cell {
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(.96) translateY(8px); }
            to   { opacity: 1; transform: scale(1)   translateY(0); }
        }
        .tab-btn { transition: background .15s, color .15s; }
    </style>

    <div class="py-10 users-panel">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ── Flash Message ── --}}
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 bg-green-50 dark:bg-green-900/30
                            border border-green-200 dark:border-green-700
                            text-green-700 dark:text-green-300
                            px-4 py-3 rounded-lg text-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- ── Filter Tabs ── --}}
            <div class="flex gap-2 mb-5 text-sm font-medium flex-wrap">
                <button onclick="filterTable('all')" id="tab-all"
                        class="tab-btn px-4 py-2 rounded-lg bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800">
                    All ({{ $users->count() }})
                </button>
                <button onclick="filterTable('approved')" id="tab-approved"
                        class="tab-btn px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    Approved ({{ $users->where('approval_status','approved')->count() }})
                </button>
                <button onclick="filterTable('pending')" id="tab-pending"
                        class="tab-btn px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    Pending ({{ $users->where('approval_status','pending')->count() }})
                </button>
                <button onclick="filterTable('disapproved')" id="tab-disapproved"
                        class="tab-btn px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    Disapproved ({{ $users->where('approval_status','disapproved')->count() }})
                </button>
            </div>

            {{-- ── Table ── --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left bg-gray-50 dark:bg-gray-700 text-xs uppercase tracking-wider
                                      text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Role</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Disapproval Reason</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($users as $user)
                                <tr class="user-row hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                                    data-status="{{ $user->approval_status }}">

                                    {{-- Name --}}
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
                                        {{ $user->name }}
                                    </td>

                                    {{-- Email --}}
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                        {{ $user->email }}
                                    </td>

                                    {{-- Role --}}
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                        {{ $user->role_label }}
                                    </td>

                                    {{-- Status Badge --}}
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs rounded-full font-semibold
                                            @if($user->approval_status === 'approved')
                                                bg-green-100  text-green-700  dark:bg-green-900/40  dark:text-green-400
                                            @elseif($user->approval_status === 'disapproved')
                                                bg-red-100    text-red-700    dark:bg-red-900/40    dark:text-red-400
                                            @else
                                                bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400
                                            @endif">
                                            {{ ucfirst($user->approval_status) }}
                                        </span>
                                    </td>

                                    {{-- ✅ Disapproval Reason — visible in table --}}
                                    <td class="px-6 py-4">
                                        @if($user->disapproval_reason)
                                            <span class="reason-cell block text-gray-600 dark:text-gray-300 text-sm"
                                                  title="{{ $user->disapproval_reason }}">
                                                {{ $user->disapproval_reason }}
                                            </span>
                                        @else
                                            <span class="text-gray-300 dark:text-gray-600 text-xs italic">
                                                {{ $user->approval_status === 'disapproved' ? 'No reason given' : '—' }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4">
                                        @if($user->role === 'admin')
                                            <span class="text-xs text-gray-400 italic">Admin Protected</span>
                                        @else
                                            <div class="flex gap-2 flex-wrap items-center">

                                                {{-- APPROVE --}}
                                                @if($user->approval_status !== 'approved')
                                                    <form method="POST"
                                                          action="{{ route('admin.users.approve', $user->id) }}">
                                                        @csrf @method('PATCH')
                                                        <button type="submit"
                                                                class="bg-green-100 hover:bg-green-200 dark:bg-green-900/40 dark:hover:bg-green-900/70
                                                                       text-green-700 dark:text-green-400
                                                                       px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                            Approve
                                                        </button>
                                                    </form>
                                                @endif

                                                {{-- DISAPPROVE — opens modal --}}
                                                @if($user->approval_status !== 'disapproved')
                                                    <button type="button"
                                                            onclick="openRejectModal({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                                            class="bg-red-100 hover:bg-red-200 dark:bg-red-900/40 dark:hover:bg-red-900/70
                                                                   text-red-700 dark:text-red-400
                                                                   px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                        Disapprove
                                                    </button>
                                                @endif

                                                {{-- DELETE --}}
                                                <form method="POST"
                                                      action="{{ route('admin.users.delete', $user->id) }}"
                                                      onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                            class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600
                                                                   text-gray-600 dark:text-gray-300
                                                                   px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         DISAPPROVE MODAL  — reason written by admin
    ══════════════════════════════════════════════ --}}
    <div id="rejectModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">

        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md mx-4 p-8"
             style="animation: modalIn .25s ease both;
                    font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;">

            {{-- Icon + title --}}
            <div class="flex items-center gap-3 mb-1">
                <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/40
                            flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                        Disapprove User
                    </h2>
                    <p class="text-xs text-gray-400">This reason will be shown to the user</p>
                </div>
            </div>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-4 mb-5">
                You are about to disapprove
                <strong id="modalUserName" class="text-red-500 font-semibold"></strong>.
                Write a clear reason so the user understands what to fix.
            </p>

            <form id="rejectForm" method="POST" action="">
                @csrf
                @method('PATCH')

                <label class="block text-xs font-semibold uppercase tracking-wider
                              text-gray-600 dark:text-gray-300 mb-2">
                    Reason <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="disapproval_reason"
                    id="rejectReason"
                    rows="4"
                    required
                    maxlength="1000"
                    placeholder="e.g. Submitted documents do not match registered details. Please resubmit with a valid government-issued ID."
                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700
                           bg-gray-50 dark:bg-gray-800
                           text-gray-900 dark:text-white
                           px-4 py-3 text-sm resize-none
                           focus:outline-none focus:ring-2 focus:ring-red-400 transition"
                    style="font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;"
                ></textarea>

                <div class="flex justify-between mt-1.5 mb-6 text-xs text-gray-400">
                    <span>The user will see exactly this message.</span>
                    <span><span id="charCount">0</span> / 1000</span>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()"
                            class="flex-1 px-4 py-2.5 rounded-xl border
                                   border-gray-300 dark:border-gray-600
                                   text-sm font-semibold
                                   text-gray-700 dark:text-gray-300
                                   hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 rounded-xl
                                   bg-red-500 hover:bg-red-600
                                   text-white text-sm font-semibold transition
                                   shadow-md shadow-red-200 dark:shadow-none">
                        Confirm Disapprove
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        /* ── MODAL ── */
        function openRejectModal(userId, userName) {
            document.getElementById('modalUserName').textContent = userName;
            document.getElementById('rejectForm').action = `/admin/users/${userId}/reject`;
            document.getElementById('rejectReason').value = '';
            document.getElementById('charCount').textContent = '0';
            const modal = document.getElementById('rejectModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => document.getElementById('rejectReason').focus(), 60);
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectModal').classList.remove('flex');
        }

        // Close on backdrop click
        document.getElementById('rejectModal').addEventListener('click', function (e) {
            if (e.target === this) closeRejectModal();
        });

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeRejectModal();
        });

        // Character counter
        document.getElementById('rejectReason').addEventListener('input', function () {
            document.getElementById('charCount').textContent = this.value.length;
        });

        /* ── FILTER TABS ── */
        function filterTable(status) {
            document.querySelectorAll('.user-row').forEach(row => {
                row.style.display =
                    (status === 'all' || row.dataset.status === status) ? '' : 'none';
            });

            // Active tab highlight
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-gray-800', 'dark:bg-gray-200', 'text-white', 'dark:text-gray-800');
                btn.classList.add('bg-gray-100', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-200');
            });
            const active = document.getElementById('tab-' + status);
            if (active) {
                active.classList.remove('bg-gray-100', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-200');
                active.classList.add('bg-gray-800', 'dark:bg-gray-200', 'text-white', 'dark:text-gray-800');
            }
        }
    </script>

</x-app-layout>