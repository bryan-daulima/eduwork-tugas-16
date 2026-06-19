<x-layout title="Edit Kategori - Eduwork Ecommerce" heading="Edit Kategori">
    <div class="card">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</x-layout>
