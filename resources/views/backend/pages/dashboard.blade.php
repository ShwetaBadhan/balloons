@extends('backend.layouts.master')
@section('title', 'Dashboard')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- Page Title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Dashboard</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Card -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-center gy-4">
                                    <div class="col-sm-8">
                                        <div class="box">
                                            <h5 class="fs-20 text-truncate">
                                                Welcome back, {{ auth()->user()->name ?? 'Admin' }}!
                                            </h5>
                                            <p class="text-muted fs-15">
                                                Here's what's happening with your business today.
                                            </p>
                                            <a href="{{ route('products.index') }}" class="btn btn-primary">View
                                                Products</a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="text-center px-2">
                                            <img src="{{ asset('assets/images/invoice-widget.png') }}" class="img-fluid"
                                                style="height: 141px" alt="" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="col-xl-12">
                        <div class="card dash-mini">
                            <div class="card-header border-0 align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">This Week's Overview</h4>
                            </div>
                            <div class="card-body pt-1">
                                <div class="row">
                                    <div class="col-lg-4 mini-widget pb-3 pb-lg-0">
                                        <div class="d-flex align-items-end">
                                            <div class="flex-grow-1">
                                                <h2 class="mb-0 fs-24">
                                                    <span class="counter-value"
                                                        data-target="{{ $totalUsers }}">{{ $totalUsers }}</span>
                                                </h2>
                                                <h5 class="text-muted fs-16 mt-2 mb-0">Total Users</h5>
                                                <p class="text-muted mt-3 pt-1 mb-0 text-truncate">
                                                    <span class="badge bg-info me-1">+2.5%</span> since last week
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 mini-widget py-3 py-lg-0">
                                        <div class="d-flex align-items-end">
                                            <div class="flex-grow-1">
                                                <h2 class="mb-0 fs-24">
                                                    <span class="counter-value"
                                                        data-target="{{ $totalProducts }}">{{ $totalProducts }}</span>
                                                </h2>
                                                <h5 class="text-muted fs-16 mt-2 mb-0">Total Products</h5>
                                                <p class="text-muted mt-3 pt-1 mb-0 text-truncate">
                                                    <span class="badge bg-success me-1">+5.1%</span> since last week
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 mini-widget pt-3 pt-lg-0">
                                        <div class="d-flex align-items-end">
                                            <div class="flex-grow-1">
                                                <h2 class="mb-0 fs-24">
                                                    <span class="counter-value"
                                                        data-target="{{ $totalCategories }}">{{ $totalCategories }}</span>
                                                </h2>
                                                <h5 class="text-muted fs-16 mt-2 mb-0">Categories</h5>
                                                <p class="text-muted mt-3 pt-1 mb-0 text-truncate">
                                                    <span class="badge bg-info me-1">+1.2%</span> since last week
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Invoices Table -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header border-0 align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Recent Products/Invoices</h4>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                                        <i class="las la-plus me-1"></i> Add New
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-nowrap align-middle mb-0">
                                        <thead>
                                            <tr class="text-muted text-uppercase">
                                                <th scope="col">Product Name</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Price</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Created Date</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentInvoices as $invoice)
                                                <tr>
                                                    <td>
                                                        <img src="{{ $invoice->image_url ?? asset('assets/images/users/user-dummy-img.jpg') }}"
                                                            alt="" class="avatar-xs rounded-circle me-2">
                                                        <a href="javascript: void(0);"
                                                            class="text-body align-middle">{{ $invoice->name }}</a>
                                                    </td>
                                                    <td>{{ $invoice->category->name ?? 'N/A' }}</td>
                                                    <td>₹{{ number_format($invoice->price, 2) }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $invoice->status === 'active' ? 'success' : 'danger' }}-subtle text-{{ $invoice->status === 'active' ? 'success' : 'danger' }} p-2">
                                                            {{ ucfirst($invoice->status ?? 'active') }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $invoice->created_at->format('d M, Y') }}</td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-4 text-muted">No products
                                                        found.</td>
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
@endsection
