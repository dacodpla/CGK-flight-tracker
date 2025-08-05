<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class FlightController extends Controller
{
    public function index()
    {
        $apiKey = env('AVIATIONSTACK_API_KEY');

        $departures = Http::get("http://api.aviationstack.com/v1/flights", [
            'access_key' => $apiKey,
            'dep_iata' => 'CGK',
        ])->json()['data'] ?? [];

        $arrivals = Http::get("http://api.aviationstack.com/v1/flights", [
            'access_key' => $apiKey,
            'arr_iata' => 'CGK',
        ])->json()['data'] ?? [];

        return view('flights', compact('departures', 'arrivals'));
    }

    public function partial()
    {
        $apiKey = env('AVIATIONSTACK_API_KEY');

        $departures = Http::get("http://api.aviationstack.com/v1/flights", [
            'access_key' => $apiKey,
            'dep_iata' => 'CGK',
        ])->json()['data'] ?? [];

        $arrivals = Http::get("http://api.aviationstack.com/v1/flights", [
            'access_key' => $apiKey,
            'arr_iata' => 'CGK',
        ])->json()['data'] ?? [];

        $response = Http::get("http://api.aviationstack.com/v1/flights", [
    'access_key' => env('AVIATIONSTACK_API_KEY'),
    'dep_iata' => 'CGK',
]);

        return view('partials.flight-table', compact('departures', 'arrivals'));
    }
}
