@php
    $flightData = [
        'flight_number' => $flight['flight']['iata'] ?? '',
        'airline' => $flight['airline']['name'] ?? '',
        'from' => $flight['departure']['airport'] ?? '',
        'to' => $flight['arrival']['airport'] ?? '',
        'status' => $flight['flight_status'] ?? '',
    ];
@endphp

<a
    href="{{ route('logbook.quickAdd', [
        'flight_number' => $flight['flight']['iata'] ?? '',
        'airline' => $flight['airline']['name'] ?? '',
        'from' => $flight['departure']['airport'] ?? '',
        'to' => $flight['arrival']['airport'] ?? '',
        'status' => $flight['flight_status'] ?? ''
    ]) }}"
    class="block bg-white text-black rounded-lg shadow-md p-4 hover:shadow-lg transition"
>
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-bold">
            {{ $flight['flight']['iata'] ?? 'N/A' }}
        </h3>
        <span class="text-xs font-medium px-2 py-1 rounded-full bg-gradient-to-r from-[#be3939] to-[#c684c6] text-white">
            {{ ucfirst($flight['flight_status'] ?? 'N/A') }}
        </span>
    </div>
    <p class="text-sm mt-1"><strong>Airline:</strong> {{ $flight['airline']['name'] ?? 'N/A' }}</p>
    <p class="text-sm"><strong>From:</strong> {{ $flight['departure']['airport'] ?? 'N/A' }}</p>
    <p class="text-sm"><strong>To:</strong> {{ $flight['arrival']['airport'] ?? 'N/A' }}</p>
</a>

