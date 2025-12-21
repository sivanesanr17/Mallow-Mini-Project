<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class BookingReportService
{
    /**
     * Apply filters to booking report query.
     */
    public function filter(Request $request): Builder
    {
        $query = Booking::with(['bus', 'user']);

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        } elseif ($request->from_date) {
            $query->where('created_at', '>=', $request->from_date);
        } elseif ($request->to_date) {
            $query->where('created_at', '<=', $request->to_date);
        }

        if ($request->filled('bus_id')) {
            $query->where('bus_id', $request->bus_id);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        return $query;
    }
}
