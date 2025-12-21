@extends('layouts.app')

@section('title', 'BlueBus | Buses')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">All Bookings</h2>
                        @if (isset($bus))
                            <small class="text-muted">
                                Bus: {{ $bus->name ?? $bus->id }}
                            </small>
                        @endif
                    </div>

                    <!-- Filters - Moved to right -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('bookings.index', ['status' => 'active']) }}"
                            class="btn btn-sm {{ ($status ?? 'active') === 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
                            Active
                        </a>

                        <a href="{{ route('bookings.index', ['status' => 'canceled']) }}"
                            class="btn btn-sm {{ ($status ?? '') === 'canceled' ? 'btn-danger' : 'btn-outline-danger' }}">
                            Canceled
                        </a>

                        <a href="{{ route('bookings.index', ['status' => 'all']) }}"
                            class="btn btn-sm {{ ($status ?? '') === 'all' ? 'btn-dark' : 'btn-outline-dark' }}">
                            All
                        </a>
                    </div>
                </div>

                <!-- Bookings Table -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Bus ID</th>
                                        <th>Bus Name</th>
                                        <th>Date</th>
                                        <th>Seats</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->id }}</td>
                                            <td>{{ $booking->user->first_name ?? '-' }}</td>
                                            <td>{{ $booking->bus->id }}</td>
                                            <td>{{ $booking->bus->bus_name }}</td>
                                            <td>{{ $booking->date_of_booking }}</td>

                                            <td>
                                                @foreach ($booking->seats as $seat)
                                                    <span class="badge bg-secondary me-1 mb-1">
                                                        {{ $seat->seat_number }}
                                                    </span>
                                                @endforeach
                                            </td>

                                            <td>
                                                <span
                                                    class="badge {{ $booking->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ ucfirst($booking->payment_status) }}
                                                </span>
                                            </td>

                                            <td>
                                                @if ($booking->trashed())
                                                    <span class="badge bg-danger">Canceled</span>
                                                @else
                                                    <span class="badge bg-success">Active</span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <!-- View -->
                                                    <a href="{{ route('bookings.show', $booking->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    <!-- Cancel only if active, not trashed, and departure is not started -->
                                                    @if (
                                                        !$booking->trashed() &&
                                                            \Carbon\Carbon::parse($booking->date_of_booking . ' ' . $booking->departure_time)->gte(now()))
                                                        <form action="{{ route('bookings.cancel', $booking->id) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to cancel Booking #{{ $booking->id }}?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>

                                        </tr>

                                        @if (!$booking->trashed())
                                            <div class="modal fade" id="cancelBookingModal{{ $booking->id }}"
                                                tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Cancel Booking</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            Are you sure you want to cancel
                                                            <strong>Booking #{{ $booking->id }}</strong>?
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary"
                                                                data-bs-dismiss="modal">No</button>

                                                            <form action="{{ route('bookings.cancel', $booking->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    Yes, Cancel
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">
                                                No bookings found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Pagination --}}
                <div class="px-2 mt-2">
                    {{ $bookings->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
