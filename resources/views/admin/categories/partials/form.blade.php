<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name"
           class="form-control"
           value="{{ old('name', $product->name ?? '') }}" required>
</div>
