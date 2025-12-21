<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Http\Requests\StoreBusRequest;
use App\Http\Requests\UpdateBusRequest;
use App\Http\Requests\BusSearchRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Services\SeatGeneratorService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Location;
use App\Services\BusAvailabilityService;
use Illuminate\Support\Facades\Log;
use App\Events\BusCancelled;

class BusController extends Controller
{
    /**
     * Display a paginated list of all buses.
     */
    public function index(): View
    {
        $buses = Bus::latest()->paginate(10);
        return view('buses.index', compact('buses'));
    }

    /**
     * Search buses by origin, destination, and calculate remaining seats.
     */
    public function search(BusSearchRequest $request, BusAvailabilityService $availabilityService): View
    {

        $travelDate = Carbon::parse($request->date);
        $now = Carbon::now('Asia/Kolkata');

        $locations = Location::orderBy('name')->pluck('name');

        $buses = Bus::where('origin', $request->origin)
            ->where('destination', $request->destination)
            ->withCount([
                'bookings as booked_seats_count' => function ($q) use ($travelDate) {
                    $q->whereDate('date_of_booking', $travelDate);
                }
            ])
            ->paginate(10)
            ->appends($request->only(['origin', 'destination', 'date']));

        $buses->getCollection()->each(function ($bus) use ($availabilityService, $travelDate, $now) {
            $availabilityService->enrich($bus, $travelDate, $now);
        });

        return view('buses.search', compact('buses', 'travelDate', 'locations'));
    }

    /**
     * Show the form to create a new bus.
     */
    public function create(): View
    {
        $locations = Location::orderBy('name')->pluck('name');
        return view('buses.create', compact('locations'));
    }

    /**
     * Store a new bus in the database.
     */
    public function store(StoreBusRequest $request, SeatGeneratorService $seatService): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $bus = Bus::create($request->validated());
            $seatService->generateSeats($bus);

            DB::commit();

            return redirect()->route('buses.index')
                ->with('success', 'Bus created successfully with seats.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error creating bus: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->validated(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create bus. Please try again.');
        }
    }

    /**
     * Show the form to edit an existing bus.
     */
    public function edit(Bus $bus): View
    {
        $locations = Location::orderBy('name')->pluck('name');
        return view('buses.edit', compact('bus', 'locations'));
    }

    /**
     * Update the bus info in the database.
     */
    public function update(UpdateBusRequest $request, Bus $bus, SeatGeneratorService $seatService): RedirectResponse
    {
        $oldSeats = $bus->total_seats;
        $newSeats = $request->total_seats;

        try {
            DB::beginTransaction();

            $bus->update($request->validated());

            if ($newSeats > $oldSeats) {
                $seatService->generateAdditionalSeats($bus, $newSeats);
            }

            if ($newSeats < $oldSeats) {
                $seatService->removeExtraSeats($bus, $newSeats);
            }
            DB::commit();

            return redirect()->route('buses.index')
                ->with('success', 'Bus updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error updating bus: ' . $e->getMessage(), [
                'exception' => $e,
                'bus_id' => $bus->id,
                'request_data' => $request->validated(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update bus. Please try again.');
        }
    }

    /**
     * Delete a bus from the database.
     */
    public function destroy(Bus $bus): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $bus->delete();

            BusCancelled::dispatch($bus);

            DB::commit();

            return redirect()->route('buses.index')
                ->with('success', 'Bus deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error deleting bus: ' . $e->getMessage(), [
                'exception' => $e,
                'bus_id' => $bus->id,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete bus. Please try again.');
        }
    }
}
