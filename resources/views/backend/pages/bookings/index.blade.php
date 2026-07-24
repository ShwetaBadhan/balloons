@extends('backend.layouts.master')
@section('title', 'Booking Leads')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- Page Title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Booking Leads</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Booking Leads</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leads Table -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive table-card">
                                    <table id="bookingsTable" class="table table-nowrap align-middle mb-0">
                                        <thead>
                                            <tr class="text-muted text-uppercase">
                                                <th>Customer</th>
                                                <th>Phone</th>
                                                <th>Service</th>
                                               
                                                <th>Event Date</th>
                                               
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($bookings as $booking)
                                                <tr>
                                                    <td class="fw-semibold">{{ $booking->name }}</td>
                                                    <td>
                                                        <a href="tel:{{ $booking->phone }}" class="text-decoration-none">
                                                            {{ $booking->phone }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $booking->category->name ?? 'N/A' }}</td>
                                                    
                                                    <td>{{ \Carbon\Carbon::parse($booking->event_date)->format('M d, Y') }}</td>
                                                    
                                                    <td class="text-center">
                                                        <div class="d-flex gap-2 justify-content-center">
                                                           

                                                            <!-- Delete -->
                                                            <form action="{{ route('bookings.destroy', $booking->id) }}" 
                                                                  method="POST" 
                                                                  class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" 
                                                                        class="btn btn-soft-danger btn-sm delete-btn" 
                                                                        data-bs-toggle="tooltip" 
                                                                        data-bs-placement="top" 
                                                                        title="Delete Lead">
                                                                    <i class="las la-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted">
                                                        <i class="las la-inbox fs-1 d-block mb-2"></i>
                                                        No booking leads found.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Delete confirmation with SweetAlert
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This booking lead will be permanently deleted.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    customClass: {
                        popup: 'rounded-3'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // 2. Success message
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-3'
                }
            });
        @endif

        // 3. Validation errors
        @if ($errors->any())
            let errorHtml = '<ul class="text-start mb-0 ps-3">';
            @foreach ($errors->all() as $error)
                errorHtml += '<li>{{ $error }}</li>';
            @endforeach
            errorHtml += '</ul>';

            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: errorHtml,
                confirmButtonText: 'Okay',
                customClass: {
                    popup: 'rounded-3'
                }
            });
        @endif

        // Initialize Bootstrap Tooltips (if your layout doesn't do it globally)
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection