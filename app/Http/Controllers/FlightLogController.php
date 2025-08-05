<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FlightLog;

class FlightLogController extends Controller
{
    public function index()
    {
        $logs = FlightLog::latest()->get();
        return view('logbook.index', compact('logs'));
    }

    public function create()
    {
        return view('logbook.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'flight_number' => 'required',
        ]);

        FlightLog::create($request->all());

        return redirect()->route('logbook.index')->with('success', 'Flight saved!');
    }

    public function edit($id)
    {
        $log = FlightLog::findOrFail($id);
        return view('logbook.edit', compact('log'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'flight_number' => 'required',
        ]);

        $log = FlightLog::findOrFail($id);
        $log->update($request->all());

        return redirect()->route('logbook.index')->with('success', 'Flight updated!');
    }

    public function destroy($id)
    {
        $log = FlightLog::findOrFail($id);
        $log->delete();

        return redirect()->route('logbook.index')->with('success', 'Flight deleted.');
    }

    public function quickAdd(Request $request)
{
    // Grab flight data from the query parameters
    $flight = $request->only(['flight_number', 'airline', 'from', 'to', 'status']);

    return view('logbook.quick-add', compact('flight'));
}

}