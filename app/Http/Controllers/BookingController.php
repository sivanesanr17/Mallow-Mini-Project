<?php

namespace App\Http\Controllers;

use App\Events\BookingCreated;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Bus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\SeatAvailabilityService;

class BookingController extends Controller
{
    /**
     * Display all bookings.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');

        $query = Booking::with(['user', 'bus', 'seats'])
            ->latest();

        if ($status === 'canceled') {
            $query->onlyTrashed();
        } elseif ($status === 'all') {
            $query->withTrashed();
        }

        $bookings = $query
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', compact('bookings', 'status'));
    }

    /**
     * Display bookings of the logged-in user.
     */
    public function myBookings(Request $request): View
    {
        $status = $request->query('status', 'active');

        $query = Booking::with(['bus', 'seats'])
            ->where('user_id', Auth::id())
            ->latest();

        if ($status === 'canceled') {
            $query->onlyTrashed();
        } elseif ($status === 'all') {
            $query->withTrashed();
        }

        $bookings = $query
            ->paginate(10)
            ->withQueryString();

        return view('bookings.my-bookings', compact('bookings', 'status'));
    }

    /**
     * Show seat selection page for a bus.
     */
    public function create(Bus $bus, SeatAvailabilityService $seatAvailabilityService): View {

        $date = request('date');

        $bus = $seatAvailabilityService->markBookedSeats($bus, $date);

        $seatChunks = $bus->seats->chunk(5);

        return view('bookings.create', [
            'bus' => $bus,
            'seatChunks' => $seatChunks,
            'date' => $date,
        ]);
    }

    /**
     * Store a new booking.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $booking = Booking::create([
                'user_id' => Auth::id(),
                'bus_id' => $request->bus_id,
                'date_of_booking' => $request->date_of_booking,
                'number_of_passengers' => count($request->seats),
                'payment_status' => 'paid',
            ]);

            foreach ($request->seats as $seatId) {
                $booking->seats()->attach($seatId);
            }

            DB::commit();

            BookingCreated::dispatch($booking);

            return redirect()
                ->route('bookings.show', $booking->id)
                ->with('success', 'Booking confirmed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error booking bus: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->validated(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to book bus. Please try again.');
        }
    }

    /**
     * Display details of a single booking.
     */
    public function show($id): View
    {
        $booking = Booking::withTrashed()
            ->with(['user', 'bus', 'seats'])
            ->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancel an existing booking.
     */
    public function cancel(int $bookingId): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $booking = Booking::with('seats')->findOrFail($bookingId);

            $booking->delete();

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Booking cancelled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to cancel booking: ' . $e->getMessage(), [
                'exception' => $e,
                'booking_id' => $bookingId,
            ]);

            return redirect()->back()
                ->with('error', 'Booking could not be cancelled. Please try again.');
        }
    }
}
