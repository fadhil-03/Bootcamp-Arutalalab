<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon; // TAMBAHAN: Import Carbon untuk handling waktu

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        try {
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
            
            if ($response->successful()) {
                $rooms = json_decode($response->getBody()->getContents(), true);
                
                // TAMBAHAN BARU: Pastikan setiap room memiliki data lengkap untuk UI dinamis
                // Jika API tidak mengembalikan capacity atau facilities, berikan default
                $rooms = collect($rooms)->map(function ($room) {
                    return [
                        'id' => $room['id'],
                        'name' => $room['name'],
                        'capacity' => $room['capacity'] ?? 0,
                        'facilities' => $room['facilities'] ?? []
                    ];
                })->toArray();
                
                return view('bookings.create', compact('rooms'));
            } else {
                // Handle error jika API tidak berhasil
                return view('bookings.create', ['rooms' => [], 'error' => 'Tidak dapat mengambil data ruangan']);
            }
        } catch (\Exception $e) {
            // Handle exception jika tidak bisa connect ke API
            return view('bookings.create', ['rooms' => [], 'error' => 'Layanan ruangan tidak tersedia: ' . $e->getMessage()]);
        }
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

        // ========== TAMBAHAN BARU: VALIDASI JADWAL BENTROK ==========
        // Konversi waktu ke format yang konsisten
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);
        $roomId = $validated['room_id'];

        // Cek apakah ada booking yang bentrok dengan jadwal yang diminta
        $conflictingBooking = Booking::where('room_id', $roomId)
            ->where(function ($query) use ($startTime, $endTime) {
                $query
                    // Kondisi 1: Waktu mulai baru berada di antara jadwal lama
                    ->where(function ($q) use ($startTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>', $startTime);
                    })
                    // Kondisi 2: Waktu selesai baru berada di antara jadwal lama
                    ->orWhere(function ($q) use ($endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>=', $endTime);
                    })
                    // Kondisi 3: Jadwal baru mengcover jadwal lama sepenuhnya
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '>=', $startTime)
                          ->where('end_time', '<=', $endTime);
                    });
            })
            ->first();

        // Jika ditemukan jadwal yang bentrok, kembalikan dengan error
        if ($conflictingBooking) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'time_conflict' => 'Ruangan tidak tersedia pada jadwal yang dipilih karena sudah dibooking pada ' . 
                                     Carbon::parse($conflictingBooking->start_time)->format('d/m/Y H:i') . ' - ' . 
                                     Carbon::parse($conflictingBooking->end_time)->format('H:i') . '.'
                ]);
        }
        // ========== AKHIR TAMBAHAN VALIDASI JADWAL BENTROK ==========

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        // TAMBAHAN BARU: Ambil data rooms juga untuk edit form agar bisa menampilkan detail dinamis
        try {
            $token = config('services.product.token');
            $response = Http::withToken($token)->get('http://layanan-ruangan-nginx/api/rooms', [
                    'Accept' => 'application/json',
                ]);
            
            if ($response->successful()) {
                $rooms = json_decode($response->getBody()->getContents(), true);
                
                // Pastikan setiap room memiliki data lengkap
                $rooms = collect($rooms)->map(function ($room) {
                    return [
                        'id' => $room['id'],
                        'name' => $room['name'],
                        'capacity' => $room['capacity'] ?? 0,
                        'facilities' => $room['facilities'] ?? []
                    ];
                })->toArray();
                
                return view('bookings.edit', compact('booking', 'rooms'));
            } else {
                return view('bookings.edit', compact('booking'))->with('rooms', []);
            }
        } catch (\Exception $e) {
            return view('bookings.edit', compact('booking'))->with('rooms', []);
        }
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

        // ========== TAMBAHAN BARU: VALIDASI JADWAL BENTROK UNTUK UPDATE ==========
        // Format waktu jika diperlukan
        $request->merge([
            'start_time' => date('Y-m-d H:i:s', strtotime($request->start_time)),
            'end_time' => date('Y-m-d H:i:s', strtotime($request->end_time)),
        ]);

        // Update validated data dengan waktu yang sudah diformat
        $validated['start_time'] = $request->start_time;
        $validated['end_time'] = $request->end_time;

        // Konversi waktu ke format yang konsisten
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);
        $roomId = $validated['room_id'];

        // Cek apakah ada booking yang bentrok (exclude booking yang sedang di-edit)
        $conflictingBooking = Booking::where('room_id', $roomId)
            ->where('id', '!=', $booking->id) // Exclude booking ini sendiri
            ->where(function ($query) use ($startTime, $endTime) {
                $query
                    ->where(function ($q) use ($startTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>', $startTime);
                    })
                    ->orWhere(function ($q) use ($endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>=', $endTime);
                    })
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '>=', $startTime)
                          ->where('end_time', '<=', $endTime);
                    });
            })
            ->first();

        // Jika ditemukan jadwal yang bentrok, kembalikan dengan error
        if ($conflictingBooking) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'time_conflict' => 'Ruangan tidak tersedia pada jadwal yang dipilih karena sudah dibooking pada ' . 
                                     Carbon::parse($conflictingBooking->start_time)->format('d/m/Y H:i') . ' - ' . 
                                     Carbon::parse($conflictingBooking->end_time)->format('H:i') . '.'
                ]);
        }
        // ========== AKHIR TAMBAHAN VALIDASI JADWAL BENTROK ==========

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