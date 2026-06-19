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
    <label for="name">Nama Kategori</label>
    <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required>
</div>

<div class="field">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
</div>
