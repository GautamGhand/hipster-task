<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name"
           class="form-control"
           value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="3">
        {{ old('description', $product->description ?? '') }}
    </textarea>
</div>

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
        <option value="">Select</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" name="price" class="form-control"
           value="{{ old('price', $product->price ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Stock</label>
    <input type="number" name="stock" class="form-control"
           value="{{ old('stock', $product->stock ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Image</label>
    <input type="file" name="image" class="form-control">

    @isset($product->image)
        <img src="{{ asset('storage/'.$product->image) }}"
             class="mt-2" width="100">
    @endisset
</div>
