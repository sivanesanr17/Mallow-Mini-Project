<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with data for dropdown inputs.
     */
    public function index(): View
    {
        $locations = Location::orderBy('name')->pluck('name');
        return view('home', compact('locations'));
    }
}
