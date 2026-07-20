@extends('backend.layouts.master')
@section('title', 'Admin Users')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Users</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">User</a></li>
                                <li class="breadcrumb-item active">Users</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="row pb-4 gy-3">
                <div class="col-sm-4">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="las la-plus me-1"></i> Add New
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive table-card">
                                <table class="table table-hover table-nowrap align-middle mb-0 datatable">
                                    <thead>
                                        <tr class="text-muted text-uppercase">
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Mobile</th>
                                            <th scope="col">Registered On</th>
                                            <th scope="col" style="width: 16%;">Status</th>
                                            <th scope="col" style="width: 12%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- ($users ?? []) se error kabhi nahi aayegi -->
                                        @forelse(($users ?? []) as $user)
                                        <tr>
                                            <td>
                                               
                                                <span class="text-body align-middle fw-medium">{{ $user->name }}</span>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->mobile ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M, Y') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $user->status === 'Active' ? 'success' : 'danger' }}-subtle text-{{ $user->status === 'Active' ? 'success' : 'danger' }} p-2">
                                                    {{ $user->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <ul class="list-inline hstack gap-2 mb-0">
                                                    <li class="list-inline-item">
                                                        <button type="button" class="btn btn-soft-info btn-sm d-inline-block edit-btn" 
                                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                                            data-id="{{ $user->id }}"
                                                            data-name="{{ $user->name }}"
                                                            data-email="{{ $user->email }}"
                                                            data-mobile="{{ $user->mobile }}"
                                                            data-status="{{ $user->status }}">
                                                            <i class="las la-pen fs-17 align-middle"></i>
                                                        </button>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <button type="button" class="btn btn-soft-danger btn-sm d-inline-block delete-btn" 
                                                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                            data-id="{{ $user->id }}"
                                                            data-action="{{ route('admin-users.destroy', $user->id) }}">
                                                            <i class="las la-trash fs-17 align-middle"></i>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No users found.</td>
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

<!-- ================= MODALS ================= -->

<!-- 1. CREATE MODAL (Updated with Password) -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <form action="{{ route('admin-users.store') }}" method="POST">
                @csrf
                <div class="modal-header p-4 pb-0">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter number">
                    </div>
                    <!-- NEW PASSWORD FIELD -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Active">Active</option>
                            <option value="Disabled">Disabled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. EDIT MODAL (Updated with Optional Password) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header p-4 pb-0">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="mobile" id="edit_mobile" class="form-control">
                    </div>
                    <!-- NEW OPTIONAL PASSWORD FIELD -->
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-muted small">(Leave blank to keep current)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Enter new password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-select" required>
                            <option value="Active">Active</option>
                            <option value="Disabled">Disabled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. DELETE MODAL -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-3">Are you sure?</h5>
                    <p class="text-muted mb-0">This action cannot be undone.</p>
                </div>
                <div class="modal-footer justify-content-center p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Minimal Script -->
<script>
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editForm');
            form.action = `/admin-users/${this.dataset.id}`; 
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_email').value = this.dataset.email;
            document.getElementById('edit_mobile').value = this.dataset.mobile || '';
            document.getElementById('edit_status').value = this.dataset.status;
        });
    });

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('deleteForm').action = this.dataset.action;
        });
    });
</script>

@endsection