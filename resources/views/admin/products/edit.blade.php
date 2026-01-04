@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Edit Product</h2>

    <form action="{{ route('admin.products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.products.partials.form', ['product' => $product])

        <button class="btn btn-primary">Update Product</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>
@endsection
