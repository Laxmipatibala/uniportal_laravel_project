<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Pending Users') }}
            </h2>
            <a href="{{ route('admin.users.index') }}"
               class="text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                ← All Users
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash --}}
            @if(session('success'))
                <div class="mb-5 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                              clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6">

                    @if($users->isEmpty())
                        <div class="text-center py-10 text-gray-500">
                            <p class="text-4xl mb-3">🎉</p>
                            <p class="font-medium">No pending users!</p>
                            <p class="text-sm mt-1">All users have been reviewed.</p>
                        </div>
                    @else

                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-300 text-left uppercase tracking-wide text-xs">
                                <tr>
                                    <th class="px-6 py-3">Name</th>
                                    <th class="px-6 py-3">Email</th>
                                    <th class="px-6 py-3">Role</th>
                                    <th class="px-6 py-3">Registered</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($users as $user)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">

                                        <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
                                            {{ $user->name }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                            {{ $user->email }}
                                        </td>
                                        <td class="px-6 py-4 capitalize text-gray-600 dark:text-gray-300">
                                            {{ $user->role_label }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                            {{ $user->created_at->diffForHumans() }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">

                                                {{-- APPROVE --}}
                                                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="text-xs bg-green-100 text-green-700 hover:bg-green-200 px-3 py-1.5 rounded-lg font-semibold transition">
                                                        ✓ Approve
                                                    </button>
                                                </form>

                                                {{-- DISAPPROVE --}}
                                                <button type="button"
                                                        onclick="openPendingRejectModal({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                                        class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg font-semibold transition">
                                                    ✕ Disapprove
                                                </button>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @endif
                </div>
            </div>

        </div>
    </div>
    <div id="pendingRejectModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md mx-4 p-8"
             style="animation: modalIn .25s ease both;">
            <div class="flex items-center gap-3 mb-1">
                <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/40 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Disapprove User</h2>
                    <p class="text-xs text-gray-400">This reason will be shown to the user</p>
                </div>
            </div>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-4 mb-5">
                You are about to disapprove <strong id="pendingModalUserName" class="text-red-500 font-semibold"></strong>.
                Write a clear reason so the user understands what to fix.
            </p>

            <form id="pendingRejectForm" method="POST" action="">
                @csrf
                @method('PATCH')

                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-2">
                    Reason <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="disapproval_reason"
                    id="pendingRejectReason"
                    rows="4"
                    required
                    maxlength="1000"
                    placeholder="e.g. Submitted documents do not match registered information. Please resubmit with a valid photo ID."
                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-400 transition"
                    oninput="document.getElementById('pendingCharCount').textContent = this.value.length"
                ></textarea>

                <div class="flex justify-between mt-1.5 mb-6 text-xs text-gray-400">
                    <span>The user will see exactly this message.</span>
                    <span><span id="pendingCharCount">0</span> / 1000</span>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closePendingRejectModal()"
                            class="flex-1 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition shadow-md shadow-red-200 dark:shadow-none">
                        Confirm Disapprove
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPendingRejectModal(userId, userName) {
            document.getElementById('pendingModalUserName').textContent = userName;
            document.getElementById('pendingRejectForm').action = `/admin/users/${userId}/reject`;
            document.getElementById('pendingRejectReason').value = '';
            document.getElementById('pendingCharCount').textContent = '0';
            const modal = document.getElementById('pendingRejectModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => document.getElementById('pendingRejectReason').focus(), 60);
        }

        function closePendingRejectModal() {
            const modal = document.getElementById('pendingRejectModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</x-app-layout>