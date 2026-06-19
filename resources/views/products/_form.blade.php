@csrf

@if ($errors->any())
    <div class="alert-error">
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="field">
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id" style="width:100%; padding:10px 12px; border:1px solid #dfe1ee; border-radius:8px; font-size:14px;">
        <option value="">-- Tanpa Kategori --</option>
        @foreach (($categories ?? []) as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="field">
    <label for="name">Nama Produk</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="field">
    <label for="price">Harga (Rp)</label>
    <input type="number" id="price" name="price" min="0" step="0.01" value="{{ old('price', $product->price ?? '') }}" required>
</div>

<div class="field">
    <label for="stock">Stok</label>
    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock ?? '') }}" required>
</div>

<div class="field">
    <label for="image">URL Gambar</label>
    <input type="text" id="image" name="image" value="{{ old('image', $product->image ?? '') }}">
</div>

<div class="field">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
</div>
