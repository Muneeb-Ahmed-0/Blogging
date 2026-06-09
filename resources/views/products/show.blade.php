@extends('products.layout')

@section('content')
<div class="card mt-5 shadow-lg border-0">
    <h2 class="card-header bg-info text-white text-center">Show Product</h2>
    <div class="card-body">

        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
            <a class="btn btn-primary btn-sm" href="{{ route('products.index') }}">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                <div class="form-group">
                    <h5 class="text-primary"><strong>Name:</strong></h5>
                    <p class="text-dark bg-light p-2 rounded">{{ $product->name }}</p>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <h5 class="text-primary"><strong>Details:</strong></h5>
                    <p class="text-dark bg-light p-2 rounded">{{ $product->detail }}</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
