@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Page Title --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">My Bookings</h2>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Bus</th>
                            <th>Booking Date</th>
                            <th>Seats</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td class="fw-semibold">{{ $booking->id }}</td>

                                <td>
                                    {{ $booking->bus->name ?? 'Bus ' . $booking->bus->id }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($booking->date_of_booking)->format('d M Y') }}
                                </td>

                                <td>
                                    @foreach($booking->seats as $seat)
                                        <span class="badge bg-secondary me-1">
                                            {{ $seat->seat_number }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    @if($booking->payment_status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($booking->payment_status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('bookings.show', $booking->id) }}"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        View
                                    </a>

                                    <form action="{{ route('bookings.cancel', $booking->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            Cancel
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No Bookings Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
