<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">
                    Here's what's happening on your account.
                </p>
            </div>

            {{-- User Info Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 flex flex-col">
                    <span class="text-xs text-gray-400 uppercase font-semibold mb-1">Unique ID</span>
                    <span class="text-lg font-mono font-bold text-gray-800 dark:text-white">
                        {{ auth()->user()->unique_id ?? '—' }}
                    </span>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 flex flex-col">
                    <span class="text-xs text-gray-400 uppercase font-semibold mb-1">Role</span>
                    <span class="text-lg font-bold text-gray-800 dark:text-white capitalize">
                        {{ auth()->user()->role }}
                    </span>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-5 flex flex-col">
                    <span class="text-xs text-gray-400 uppercase font-semibold mb-1">Account Status</span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs
                                 font-semibold bg-green-100 text-green-800 w-fit">
                        Approved ✓
                    </span>
                </div>

            </div>

            {{-- Quick Links --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                <h3 class="text-md font-semibold text-gray-700 dark:text-gray-200 mb-4">
                    Quick Links
                </h3>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('discover.events') }}"
                       class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-500
                              transition text-sm font-medium">
                        Discover Events
                    </a>
                    <a href="{{ route('events.index') }}"
                       class="bg-gray-800 text-white px-5 py-2 rounded-lg hover:bg-gray-700
                              transition text-sm font-medium">
                        My Events
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-500
                              transition text-sm font-medium">
                        Edit Profile
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>