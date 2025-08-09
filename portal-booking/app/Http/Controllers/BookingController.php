<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $client = new \GuzzleHttp\Client(['timeout' => 15]);
        $token = config('services.product.token');
        $response = Http::withToken($token)->get('http://layanan-ruangan-nginx/api/rooms', [
                'Accept' => 'application/json',
            ]);
        // $response = $client->request('GET', 'http://layanan-ruangan-nginx/api/rooms', [
        //     'http_errors' => false,
        //     'headers' => [
        //         'Accept' => 'application/json',
        //     ],
        // ]);
        $rooms = json_decode($response->getBody()->getContents(), true);
        return view('bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->merge([
    'start_time' => date('Y-m-d H:i:s', strtotime($request->start_time)),
    'end_time' => date('Y-m-d H:i:s', strtotime($request->end_time)),
    ]);

        $validated = $request->validate([
            'user_id' => 'required|integer',
            'room_id' => 'required|integer',
            'title' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
        ]);

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'room_id' => 'required|integer',
            'title' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);
        //dd($request->all());
        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}
