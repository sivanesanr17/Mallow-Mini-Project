<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bus;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with([
            'user',
            'bus',
            'seats'
        ])->latest()->get();

        return view('bookings.index', compact('bookings'));
    }

    public function myBookings(): View
    {
        $bookings = Booking::with([
            'bus',
            'seats'
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.my-bookings', compact('bookings'));
    }

    public function create($busId): View
    {
        $bus = Bus::with('seats')->findOrFail($busId);

        $date = request()->query('date'); // GET parameter

        if ($date) {
            // Get seats already booked on that date
            $bookedSeatIds = Booking::where('bus_id', $busId)
                ->where('date_of_booking', $date)
                ->with('seats')
                ->get()
                ->pluck('seats.*.id')
                ->flatten()
                ->toArray();

            $availableSeats = $bus->seats()
                ->whereNotIn('id', $bookedSeatIds)
                ->get();
        } else {
            $availableSeats = collect(); // empty if date not selected
        }

        return view('bookings.create', compact('bus', 'availableSeats', 'date'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'date_of_booking' => 'required|date',
            'seats' => 'required|array',
            'seats.*.seat_id' => 'required|exists:seats,id',
            'seats.*.passenger_name' => 'required|string',
        ]);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'bus_id' => $request->bus_id,
            'date_of_booking' => $request->date_of_booking,
            'number_of_passengers' => count($request->seats),
            'payment_status' => 'paid',
        ]);

        foreach ($request->seats as $seatData) {
            $booking->seats()->attach($seatData['seat_id'], [
                'passenger_name' => $seatData['passenger_name'],
            ]);

            Seat::where('id', $seatData['seat_id'])
                ->update(['status' => 'booked']);
        }

        return redirect()->route('bookings.show', $booking->id);
    }
    public function show($bookingId)
    {
        $booking = Booking::with([
            'user',
            'bus',
            'seats'
        ])->findOrFail($bookingId);

        return view('bookings.show', compact('booking'));
    }
    public function cancel($bookingId)
    {
        $booking = Booking::with('seats')->findOrFail($bookingId);

        foreach ($booking->seats as $seat) {
            $seat->update(['status' => 'available']);
        }

        $booking->delete();

        return redirect()->route('bookings.my')->with('success', 'Booking cancelled successfully.');
    }
    public function adminBookingsByBus($busId)
    {
        $bus = Bus::with(['bookings.user', 'bookings.seats'])->findOrFail($busId);

        $bookings = $bus->bookings()->latest()->get();

        return view('bookings.index', compact('bus', 'bookings'));
    }
}
