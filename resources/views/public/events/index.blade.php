<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Discover Events') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col md:flex-row gap-6">

            <!-- Sidebar / Filters -->
            <div class="w-full md:w-1/4">
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Filters</h3>

                    <form action="{{ route('discover.events') }}" method="GET">

                        <div class="mb-4">
                            <x-input-label for="keyword" :value="__('Keyword Search')" />
                            <x-text-input id="keyword" class="block mt-1 w-full" type="text" name="keyword"
                                value="{{ request('keyword') }}" placeholder="Search titles or descriptions..." />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="theme" :value="__('Theme')" />
                            <x-text-input id="theme" class="block mt-1 w-full" type="text" name="theme"
                                value="{{ request('theme') }}" placeholder="e.g. Technology" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="category" :value="__('Category')" />
                            <x-text-input id="category" class="block mt-1 w-full" type="text" name="category"
                                value="{{ request('category') }}" placeholder="e.g. Conference" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="location" :value="__('Location')" />
                            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location"
                                value="{{ request('location') }}" placeholder="e.g. New York" />
                        </div>

                        <div class="flex items-center justify-between mt-4">
                            <a href="{{ route('discover.events') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                Clear
                            </a>

                            <x-primary-button>
                                {{ __('Filter') }}
                            </x-primary-button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="w-full md:w-3/4">
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                    @if ($events->isEmpty())
                        <p class="text-gray-900 dark:text-gray-100">
                            No events found matching your criteria.
                        </p>
                    @else

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                            @foreach ($events as $event)
                                <div
                                    class="border rounded-lg p-5 shadow-sm dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col justify-between">

                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                            {{ $event->title }}
                                        </h3>

                                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                            <p><span class="font-semibold">Theme:</span> {{ $event->theme ?: 'N/A' }}</p>
                                            <p><span class="font-semibold">Category:</span> {{ $event->category ?: 'N/A' }}</p>
                                            <p><span class="font-semibold">Location:</span> {{ $event->location ?: 'N/A' }}</p>
                                            <p>
                                                <span class="font-semibold">Date:</span>
                                                {{ $event->event_date ? $event->event_date->format('M d, Y') : 'TBA' }}
                                            </p>
                                        </div>

                                        <p class="mt-3 text-sm text-gray-800 dark:text-gray-300 line-clamp-3">
                                            {{ $event->description }}
                                        </p>
                                    </div>

                                    <div class="mt-4 pt-4 border-t dark:border-gray-700 flex justify-between items-center">

                                        {{-- FIXED: organizer instead of proposer --}}
                                        <span class="text-xs text-gray-500">
                                            By {{ $event->organizer?->name ?? 'Unknown' }}
                                        </span>

                                        <a href="{{ route('events.show', $event) }}"
                                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                            View Details
                                        </a>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <div class="mt-6">
                            {{ $events->links() }}
                        </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>