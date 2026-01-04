@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Edit Category</h2>

    <form action="{{ route('admin.categories.update', $category) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.categories.partials.form', ['category' => $category])

        <button class="btn btn-primary">Update Category</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>
@endsection
