@extends('layouts.app')

@section('title', 'BlueBus | Report')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Booking Reports</h2>

                    <a href="{{ route('reports.export.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                </div>

                <!-- Filters Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">From Date</label>
                                <input type="date" name="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">To Date</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Bus</label>
                                <select name="bus_id" class="form-select">
                                    <option value="">All Buses</option>
                                    @foreach ($buses as $bus)
                                        <option value="{{ $bus->id }}" @selected(request('bus_id') == $bus->id)>
                                            {{ $bus->bus_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Payment Status</label>
                                <select name="payment_status" class="form-select">
                                    <option value="">All</option>
                                    <option value="paid" @selected(request('payment_status') === 'paid')>
                                        Paid
                                    </option>
                                    <option value="unpaid" @selected(request('payment_status') === 'unpaid')>
                                        Unpaid
                                    </option>
                                </select>
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-funnel me-1"></i> Generate Report
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Results Table -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Bus</th>
                                        <th>Date</th>
                                        <th>Payment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings as $booking)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $booking->user->first_name }} {{ $booking->user->last_name }}</td>
                                            <td>{{ $booking->bus->bus_name }}</td>
                                            <td>{{ $booking->created_at->format('d-m-Y') }}</td>
                                            <td>
                                                <span
                                                    class="badge
                                                {{ $booking->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ ucfirst($booking->payment_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No records found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="px-2 mt-2">
                    {{ $bookings->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
