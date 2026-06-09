@extends('products.layout')

@section('content')
<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color: #003366;">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="{{ asset('images/1.png') }}" alt="Logo" style="height: 40px;" class="me-2">
            <span class="fw-bold fs-4 text-uppercase">Admin Panel</span>
        </a>

        <!-- Toggle Button for Mobile View -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link fw-bold text-light px-3" href="{{ route('products.index') }}">
                        <i class="fa-solid fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-light px-3" href="{{ route('products.create') }}">
                        <i class="fa-solid fa-plus-circle"></i> Create Product
                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link fw-bold text-light px-3" style="text-decoration: none;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-sign-out-alt"></i> Logout
                    </button>
                    </form>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                    </form>
                </li>

            </ul>
        </div>
    </div>
</nav>



<div class="container mt-5">
    <div class="card shadow-lg border-0">
    <div class="card-header bg-success text-white text-center">
        <h3 class="mb-0">Manage Your Products</h3>
    </div>
        <div class="text-center my-4">
        <img src="{{ asset('images/2.jpg') }}" alt="Admin Panel Image" class="img-fluid rounded" style="max-width: 50%; height: auto;">
        </div>
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Product List</h5>
                <a class="btn btn-success btn-sm px-4" href="{{ route('products.create') }}">
                    <i class="fa fa-plus"></i> Add Product
                </a>
            </div>

            <table id="productTable" class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th width="80px">No</th>
                    <th>Name</th>
                    <th>Details</th>
                    <th width="250px">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="text-center">
                        <td>{{ ++$i }}</td>
                        <td class="text-start">{{ $product->name }}</td>
                        <td class="text-start">{{ $product->detail }}</td>
                        <td>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-flex justify-content-center gap-2">
                                <a class="btn btn-info btn-sm" href="{{ route('products.show', $product->id) }}">
                                    <i class="fa-solid fa-eye"></i> Show
                                </a>
                                <a class="btn btn-primary btn-sm" href="{{ route('products.edit', $product->id) }}">
                                    <i class="fa-solid fa-edit"></i> Edit
                                </a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">There are no products available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <script>
            $(document).ready(function() {
                $('#productTable').DataTable({
                    "paging": true,            // Enable pagination
                    "lengthChange": false,     // Disable length change
                    "searching": true,         // Enable searching
                    "ordering": true,          // Enable column ordering
                    "info": true,              // Show info about table data
                    "autoWidth": false         // Disable auto width
                });
            });
        </script>



            <div class="d-flex justify-content-center mt-4">
                {!! $products->links() !!}
            </div>

        </div>
    </div>
</div>
@endsection
