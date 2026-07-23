<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>{{ config('app.name') }} | @yield('title', 'User Panel') </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- App favicon -->
   <link rel="icon" type="image/x-icon" href="{{ $settings->favicon_url }}">

    <!-- plugin css -->
    <link href="{{ url('libs/jsvectormap/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Layout config Js -->
    <script src="{{ url('js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ url('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ url('css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/treant-js/1.0/Treant.css">
    <link href="{{ url('css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">
    @stack('styles')

</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('backend.components.top-header')
        @yield('content')
        @include('backend.components.sidebar')

    </div>
    <!-- JAVASCRIPT -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ url('libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ url('libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ url('libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ url('js/plugins.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <!-- apexcharts -->
    <script src="{{ url('libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Vector map-->
    <script src="{{ url('libs/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ url('libs/jsvectormap/maps/world-merc.js') }}"></script>

    <!-- Dashboard init -->
    <script src="{{ url('js/pages/dashboard.init.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.3.0/raphael.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/treant-js/1.0/Treant.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- SweetAlert2 CDN (Add this if not already in your master layout) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        // 1. Show Success Message
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-3',
                    title: 'fs-5'
                }
            });
        @endif

        // 2. Show Error / Validation Messages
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
                    popup: 'rounded-3',
                    title: 'fs-5'
                }
            });
        @endif

        // 3. Optional: Enhance Delete Modal with SweetAlert Confirmation
        // This replaces the basic form submit with a final clean confirmation
        document.querySelectorAll('#deleteForm').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formElement = this;

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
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
                        formElement.submit();
                    }
                });
            });
        });
        $(document).ready(function() {
            $('#productsTable').DataTable({
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                ordering: true,
                searching: true,
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ products",
                    info: "Showing _START_ to _END_ of _TOTAL_ products",
                    infoEmpty: "No products available",
                    zeroRecords: "No matching products found",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                },
                columnDefs: [{
                    orderable: false,
                    targets: [0, 6] // Image & Action columns
                }]
            });
        });
    </script>
    <!-- App js -->
    <script src="{{ url('js/app.js') }}"></script>
    <script>
        function showToast(message, type = 'success') {
            const toast = document.getElementById('mainToast');
            const toastMessage = document.getElementById('toastMessage');
            toast.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');
            toast.classList.add(type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : type === 'warning' ?
                'bg-warning' : 'bg-info');
            toastMessage.textContent = message;
            new bootstrap.Toast(toast, {
                delay: 4000
            }).show();
        }
    </script>
    @stack('scripts')
</body>

</html>
