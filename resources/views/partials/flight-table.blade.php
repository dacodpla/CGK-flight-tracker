{{-- Dummy Data Generator --}}
@php
    $dummyFlights = [
        [
            'flight' => ['iata' => 'GA123'],
            'airline' => ['name' => 'Garuda Indonesia'],
            'departure' => ['airport' => 'Soekarno-Hatta'],
            'arrival' => ['airport' => 'Ngurah Rai'],
            'flight_status' => 'scheduled'
        ],
        [
            'flight' => ['iata' => 'QZ456'],
            'airline' => ['name' => 'AirAsia'],
            'departure' => ['airport' => 'Soekarno-Hatta'],
            'arrival' => ['airport' => 'Kuala Lumpur'],
            'flight_status' => 'active'
        ],
        [
            'flight' => ['iata' => 'JT789'],
            'airline' => ['name' => 'Lion Air'],
            'departure' => ['airport' => 'Soekarno-Hatta'],
            'arrival' => ['airport' => 'Yogyakarta'],
            'flight_status' => 'landed'
        ]
    ];
@endphp

{{-- Departures --}}
<h2 class="text-xl font-bold mb-4 mt-8">Departures</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($departures as $flight)
        @include('partials.flight-card', ['flight' => $flight])
    @empty
        @foreach ($dummyFlights as $flight)
            @include('partials.flight-card', ['flight' => $flight])
        @endforeach
    @endforelse
</div>

{{-- Arrivals --}}
<h2 class="text-xl font-bold mb-4 mt-12">Arrivals</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($arrivals as $flight)
        @include('partials.flight-card', ['flight' => $flight])
    @empty
        @foreach ($dummyFlights as $flight)
            @include('partials.flight-card', ['flight' => $flight])
        @endforeach
    @endforelse
</div>
