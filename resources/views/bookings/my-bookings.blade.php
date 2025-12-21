@extends('layouts.app')

@section('title', 'BlueBus | My Bookings')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">My Bookings</h2>

                    <!-- Filters -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('bookings.my', ['status' => 'active']) }}"
                            class="btn btn-sm {{ ($status ?? 'active') === 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
                            Active
                        </a>

                        <a href="{{ route('bookings.my', ['status' => 'canceled']) }}"
                            class="btn btn-sm {{ ($status ?? '') === 'canceled' ? 'btn-danger' : 'btn-outline-danger' }}">
                            Canceled
                        </a>

                        <a href="{{ route('bookings.my', ['status' => 'all']) }}"
                            class="btn btn-sm {{ ($status ?? '') === 'all' ? 'btn-dark' : 'btn-outline-dark' }}">
                            All
                        </a>
                    </div>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Bookings Table -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Bus</th>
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
                                            <td>{{ $booking->bus->bus_name ?? 'Bus ' . $booking->bus->id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($booking->date_of_booking)->format('d M Y') }}</td>

                                            <td>
                                                @foreach ($booking->seats as $seat)
                                                    <span
                                                        class="badge bg-secondary me-1 mb-1">{{ $seat->seat_number }}</span>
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

                                                    <!-- Cancel (if active & date not passed) -->
                                                    @if (
                                                        !$booking->trashed() &&
                                                            \Carbon\Carbon::parse($booking->date_of_booking)->startOfDay()->gte(now()->startOfDay()))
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
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No bookings found</td>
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
