<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight"
                style="font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;">
                {{ __('Manage Organizers') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}"
               class="text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                ← Dashboard
            </a>
        </div>
    </x-slot>

    <style>
        body, .organizers-panel, .organizers-panel * {
            font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, sans-serif !important;
        }
        .reason-cell {
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }
    </style>

    <div class="py-10 organizers-panel">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg text-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left bg-gray-50 dark:bg-gray-700 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Disapproval Reason</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($organizers as $organizer)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">{{ $organizer->name }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $organizer->email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs rounded-full font-semibold
                                            @if($organizer->approval_status === 'approved')
                                                bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400
                                            @elseif($organizer->approval_status === 'disapproved')
                                                bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400
                                            @else
                                                bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400
                                            @endif">
                                            {{ ucfirst($organizer->approval_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($organizer->disapproval_reason)
                                            <span class="reason-cell block text-gray-600 dark:text-gray-300 text-sm"
                                                  title="{{ $organizer->disapproval_reason }}">
                                                {{ $organizer->disapproval_reason }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 dark:text-gray-500 text-xs italic">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            @if($organizer->approval_status === 'pending')
                                                <form method="POST" action="{{ route('admin.organizers.approve', $organizer->id) }}">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-green-100 text-green-700 hover:bg-green-200 transition">
                                                        Approve
                                                    </button>
                                                </form>
                                                <button type="button" onclick="document.getElementById('organizerRejectForm{{ $organizer->id }}').submit()"
                                                        class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                                    Disapprove
                                                </button>
                                            @else
                                                <form method="POST" action="{{ route('admin.organizers.delete', $organizer->id) }}" onsubmit="return confirm('Remove {{ addslashes($organizer->name) }}?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                                        Remove
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        @if($organizer->approval_status === 'pending')
                                            <form id="organizerRejectForm{{ $organizer->id }}" method="POST" action="{{ route('admin.organizers.disapprove', $organizer->id) }}" style="display:none;">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="disapproval_reason" value="Disapproved by admin">
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No organizers found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $organizers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
