<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Flight Logbook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-black font-sans" style="font-family: Helvetica, sans-serif;">

    <div class="max-w-6xl mx-auto px-6 py-10 space-y-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold tracking-tight">My Flight Logbook</h1>
            <a href="{{ route('logbook.create') }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-[#be3939] to-[#c684c6] text-white px-4 py-2 rounded shadow hover:opacity-90 transition">
                {{-- Plus Icon --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Flight
            </a>
        </div>

        {{-- Log Entries --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($logs as $log)
                <div class="border border-gray-200 rounded-lg shadow-sm p-6 space-y-2 bg-white">
                    <div class="text-xl font-semibold">{{ $log->flight_number }}</div>
                    <div class="text-sm text-gray-500">{{ $log->airline ?? 'Unknown Airline' }}</div>

                    <div class="flex justify-between text-sm mt-4">
                        <div><span class="font-medium">From:</span> {{ $log->from }}</div>
                        <div><span class="font-medium">To:</span> {{ $log->to }}</div>
                    </div>

                    <div class="text-sm mt-2">
                        <span class="font-medium">Status:</span> {{ $log->status ?? 'N/A' }}
                    </div>

                    @if($log->note)
                        <div class="text-sm text-gray-700 italic mt-2">
                            "{{ $log->note }}"
                        </div>
                    @endif

                    <div class="flex items-center justify-between mt-4">
                        <a href="{{ route('logbook.edit', $log->id) }}"
                           class="text-blue-600 hover:underline flex items-center gap-1 text-sm">
                            {{-- Pencil Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15.232 5.232l3.536 3.536M9 13l6-6 3 3-6 6H9v-3z"/>
                            </svg>
                            Edit
                        </a>

                        <form action="{{ route('logbook.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Delete this flight?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 hover:underline flex items-center gap-1 text-sm">
                                {{-- Trash Icon --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-600">No flights logged yet.</p>
            @endforelse
        </div>
    </div>

</body>
</html>
