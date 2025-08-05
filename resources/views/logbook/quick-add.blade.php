<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Flight</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-black font-sans" style="font-family: Helvetica, sans-serif;">

<div class="max-w-xl mx-auto px-6 py-10 space-y-6">
    <h1 class="text-3xl font-bold mb-6">Add Flight to Logbook</h1>

    <form action="{{ route('logbook.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold mb-1">Flight Number *</label>
            <input type="text" name="flight_number" required value="{{ $flight['flight_number'] ?? '' }}"
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#c684c6]">
        </div>

        <div>
            <label class="block font-semibold mb-1">Airline</label>
            <input type="text" name="airline" value="{{ $flight['airline'] ?? '' }}"
                   class="w-full border border-gray-300 rounded px-4 py-2">
        </div>

        <div class="flex gap-4">
            <div class="w-1/2">
                <label class="block font-semibold mb-1">From</label>
                <input type="text" name="from" value="{{ $flight['from'] ?? '' }}"
                       class="w-full border border-gray-300 rounded px-4 py-2">
            </div>
            <div class="w-1/2">
                <label class="block font-semibold mb-1">To</label>
                <input type="text" name="to" value="{{ $flight['to'] ?? '' }}"
                       class="w-full border border-gray-300 rounded px-4 py-2">
            </div>
        </div>

        <div>
    <label class="block font-semibold mb-1">Status</label>
    <select name="status"
            class="w-full border border-gray-300 rounded px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#c684c6]">
        @php
            $statuses = ['scheduled', 'active', 'landed', 'cancelled', 'incident', 'diverted'];
        @endphp

        @foreach ($statuses as $option)
            <option value="{{ $option }}" {{ (isset($flight['status']) && $flight['status'] === $option) ? 'selected' : '' }}>
                {{ ucfirst($option) }}
            </option>
        @endforeach
    </select>
</div>


        <div>
            <label class="block font-semibold mb-1">Note</label>
            <textarea name="note" rows="4"
                      class="w-full border border-gray-300 rounded px-4 py-2"
                      placeholder="Add a note about this flight..."></textarea>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('logbook.index') }}" class="text-sm text-gray-500 hover:underline">← Back to Logbook</a>
            <button type="submit"
                    class="bg-gradient-to-r from-[#be3939] to-[#c684c6] text-white px-6 py-2 rounded shadow hover:opacity-90 transition">
                Save Flight
            </button>
        </div>
    </form>
</div>
</body>
</html>
