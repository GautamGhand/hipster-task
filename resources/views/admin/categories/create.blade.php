@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Create Category</h2>

    <form action="{{ route('admin.categories.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        @include('admin.categories.partials.form')

        <button class="btn btn-success">Save Category</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>
@endsection
