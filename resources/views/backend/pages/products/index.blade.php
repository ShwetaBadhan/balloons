@extends('backend.layouts.master')
@section('title', 'Products')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Products</h4>
                        </div>
                    </div>
                </div>

                <div class="row pb-4">
                    <div class="col-sm-4">
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="las la-plus me-1"></i> Add Product
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr class="text-muted text-uppercase">
                                                <th>Image</th>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Price</th>
                                                <th>Status</th>
                                                <th>Badge</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($products as $product)
                                                <tr>
                                                    <td>
                                                        <img src="{{ $product->image_url ?? asset('assets/images/placeholder.jpg') }}"
                                                            alt="{{ $product->name }}" class="rounded"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    </td>
                                                    <td>{{ $product->name }}</td>
                                                    <td>{{ $product->category->name }}</td>
                                                    <td>₹{{ number_format($product->price, 2) }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $product->status === 'active' ? 'success' : 'danger' }}">
                                                            {{ ucfirst($product->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($product->badge)
                                                            <span
                                                                class="badge bg-{{ $product->badge === 'premium' ? 'warning' : ($product->badge === 'new' ? 'success' : 'info') }}">
                                                                {{ $product->badge_text ?? ucfirst($product->badge) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('products.edit', $product->id) }}"
                                                            class="btn btn-soft-info btn-sm">
                                                            <i class="las la-pen"></i>
                                                        </a>

                                                        <!-- Updated Delete Button -->
                                                        <form action="{{ route('products.destroy', $product->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                class="btn btn-soft-danger btn-sm delete-btn">
                                                                <i class="las la-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <!-- Fixed colspan to 7 to match the number of headers -->
                                                    <td colspan="7" class="text-center py-4 text-muted">No products
                                                        found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    {{ $products->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 CDN (Remove if already included in your master layout) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Delete confirmation with SweetAlert
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form'); // Finds the parent form

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This product will be permanently deleted.",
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
    </script>
@endsection
