@extends('layouts.app')

@section('title', 'BlueBus | Locations')

@section('content')
<div class="container py-4">
    {{-- Page Heading --}}
    <h2 class="mb-4 text-center">Available Locations (Pickup & Drop)</h2>
    
    {{-- Centered list of locations --}}
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            {{-- List group to display locations --}}
            <ul class="list-group text-center">
                @foreach($locations as $location)
                    <li class="list-group-item">{{ $location }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection