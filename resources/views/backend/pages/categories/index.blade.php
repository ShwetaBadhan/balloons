@extends('backend.layouts.master')
@section('title', 'Categories')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Categories</h4>
                        </div>
                    </div>
                </div>

                <div class="row pb-4">
                    <div class="col-sm-4">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="las la-plus me-1"></i> Add Category
                        </button>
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
                                                <th>Name</th>
                                                <th>Slug</th>
                                                <th>Data Cats</th>
                                                <th>Products</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($categories as $category)
                                                <tr>
                                                    <td>{{ $category->name }}</td>
                                                    <td><code>{{ $category->slug }}</code></td>
                                                    <td><code>{{ $category->data_cats }}</code></td>
                                                    <td>{{ $category->products_count }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $category->status === 'active' ? 'success' : 'danger' }}">
                                                            {{ ucfirst($category->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <!-- Edit Button -->
                                                        <button class="btn btn-soft-info btn-sm edit-btn"
                                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                                            data-id="{{ $category->id }}" 
                                                            data-name="{{ $category->name }}"
                                                            data-data-cats="{{ $category->data_cats }}"
                                                            data-status="{{ $category->status }}">
                                                            <i class="las la-pen"></i>
                                                        </button>
                                                        
                                                        <!-- Delete Button (Wrapped in Form) -->
                                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn btn-soft-danger btn-sm delete-btn">
                                                                <i class="las la-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-4 text-muted">No categories found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    {{ $categories->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Data Cats (optional)</label>
                            <input type="text" name="data_cats" class="form-control" placeholder="e.g., birthday kids">
                            <small class="text-muted">Leave blank to auto-generate from name</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Data Cats</label>
                            <input type="text" name="data_cats" id="edit_data_cats" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 CDN (Remove if already in master layout) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Edit button data population
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('editForm').action = `/categories/${this.dataset.id}`;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_data_cats').value = this.dataset.dataCats || '';
                document.getElementById('edit_status').value = this.dataset.status;
            });
        });

        // 2. Delete confirmation with SweetAlert
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form'); // Now correctly finds the form wrapper

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This category will be permanently deleted.",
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

        // 3. Success message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                customClass: { popup: 'rounded-3' }
            });
        @endif

        // 4. Validation errors
        @if($errors->any())
            let errorHtml = '<ul class="text-start mb-0 ps-3">';
            @foreach($errors->all() as $error)
                errorHtml += '<li>{{ $error }}</li>';
            @endforeach
            errorHtml += '</ul>';

            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: errorHtml,
                confirmButtonText: 'Okay',
                customClass: { popup: 'rounded-3' }
            });
        @endif
    </script>
@endsection