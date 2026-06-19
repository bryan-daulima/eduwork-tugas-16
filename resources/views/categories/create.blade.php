<x-layout title="Tambah Kategori - Eduwork Ecommerce" heading="Tambah Kategori">
    <div class="card">
        <form action="{{ route('categories.store') }}" method="POST">
            @include('categories._form')
        </form>
    </div>
</x-layout>
