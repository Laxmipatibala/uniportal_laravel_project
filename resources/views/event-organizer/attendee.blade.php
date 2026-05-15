<x-app-layout>
  <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
          <h2 class="text-2xl font-semibold text-gray-900">Attendee Details</h2>
          <div class="mt-4 space-y-4 text-sm text-gray-700">
            <div><strong>Attendee:</strong> {{ $registration->user->name }} ({{ $registration->user->email }})</div>
            <div><strong>Event:</strong> {{ $registration->event->title }}</div>
            <div><strong>Venue:</strong> {{ $registration->event->venue }}</div>
            <div><strong>Registered On:</strong> {{ $registration->created_at->format('d M Y H:i') }}</div>
            <div><strong>Status:</strong> <span class="font-semibold">{{ ucfirst($registration->status) }}</span></div>
            @if($registration->notes)
              <div><strong>Notes:</strong> {{ $registration->notes }}</div>
            @endif
          </div>
          <div class="mt-6 flex gap-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md">Back to Dashboard</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
