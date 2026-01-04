@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Create Product</h2>

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        @include('admin.products.partials.form')

        <button class="btn btn-success">Save Product</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>
@endsection
