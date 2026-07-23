@extends('backend.layouts.master')
@section('title', 'Posts')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Posts</h4>
                        </div>
                    </div>
                </div>

                <div class="row pb-4">
                    <div class="col-sm-4">
                        <a href="{{ route('posts.create') }}" class="btn btn-primary">
                            <i class="las la-plus me-1"></i> Add Post
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive table-card">
                                    <table id="postsTable" class="table table-nowrap align-middle mb-0">
                                        <!-- Inside resources/views/backend/pages/posts/index.blade.php -->
                                        <thead>
                                            <tr class="text-muted text-uppercase">
                                                <th>Title</th>
                                                <th>Slug</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($posts as $post)
                                                <tr>
                                                    <td class="fw-semibold">{{ $post->title }}</td>
                                                    <td>{{ $post->url }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $post->status === 'published' ? 'success' : 'warning' }}">
                                                            {{ ucfirst($post->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $post->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('posts.edit', $post->id) }}"
                                                            class="btn btn-soft-info btn-sm">
                                                            <i class="las la-pen"></i>
                                                        </a>

                                                        <form action="{{ route('posts.destroy', $post->id) }}"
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
                                                    <td colspan="5" class="text-center py-4 text-muted">No posts found.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination (if using paginate() in controller) -->
                                @if (method_exists($posts, 'links'))
                                    <div class="mt-3">
                                        {{ $posts->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Delete confirmation with SweetAlert
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This post will be permanently deleted.",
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
