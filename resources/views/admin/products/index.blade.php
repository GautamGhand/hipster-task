@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Products</h2>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">
            + Add Product
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $product->image) }}" width="60" height="60">
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>₹{{ $product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="card mb-4 border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Bulk Product Import (Max 100k Records)</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf
                    <div class="col-md-8">
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                            required>
                        <div class="form-text text-muted">
                            Accepted formats: <strong>.csv, .xlsx</strong>.
                            <a href="{{ asset('products_sample_import.csv') }}" download>Download Sample
                                Template</a>
                        </div>
                        @error('file')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-file-import"></i> Start Background Import
                        </button>
                    </div>
                </form>

                <div id="import-notification" class="mt-3 d-none">
                    <div class="alert alert-info d-flex align-items-center">
                        <div class="spinner-border spinner-border-sm me-2"></div>
                        <span>Processing 100k products... You can continue working; we'll notify you when finished.</span>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        {{ $products->links() }}
    </div>
@endsection
