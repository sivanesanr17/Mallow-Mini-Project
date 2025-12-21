<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Location;

class LocationController extends Controller
{
    /**
     * Display a list of all available locations.
     */
    public function index(): View
    {
        $locations = Location::orderBy('name')->pluck('name');
        return view('locations.index', compact('locations'));
    }
}
