<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Playstation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::where(
            'user_id',
            auth()->id()
        )->get();

        return view(
            'pembeli.bookings.index',
            compact('bookings')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $playstations = \App\Models\Playstation::all();

        return view(
            'pembeli.bookings.create',
            compact('playstations')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'playstation_id' => 'required',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'durasi' => 'required|integer|min:1'
        ]);

        $durasi = (int) $request->durasi;
        
        $mulai = Carbon::parse(
            $request->jam_mulai
        );

        $selesai = $mulai
            ->copy()
            ->addHours(
                $durasi
            );

        $bookings = Booking::where(
            'playstation_id',
            $request->playstation_id
        )
        ->where(
            'tanggal',
            $request->tanggal
        )
        ->get();

        foreach ($bookings as $booking) {

            $existingMulai =
                Carbon::parse(
                    $booking->jam_mulai
                );

            $existingSelesai =
                $existingMulai
                ->copy()
                ->addHours(
                    (int) $booking->durasi
                );

            if (
                $mulai < $existingSelesai &&
                $selesai > $existingMulai
            ) {

                return back()
                    ->withErrors([
                        'jam' =>
                        'Jadwal bentrok'
                    ]);
            }
        }

        $playstation =
            Playstation::findOrFail(
                $request->playstation_id
            );

        $total =
            $playstation->harga_per_jam
            * $durasi;

        Booking::create([
            'user_id' => auth()->id(),

            'playstation_id' =>
                $request->playstation_id,

            'tanggal' =>
                $request->tanggal,

            'jam_mulai' =>
                $request->jam_mulai,

            'durasi' =>
                $request->durasi,

            'total_harga' =>
                $total,

            'status' => 'pending'
        ]);

        return redirect()
            ->route(
                'bookings.index'
            );

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        string $id
    )
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Booking::destroy($id);

        return back();
    }
}