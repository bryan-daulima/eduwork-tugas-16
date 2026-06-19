@props(['heading' => 'Eduwork Ecommerce'])
<header>
    <h1>{{ $heading }}</h1>
    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('categories.index') }}">Kategori</a>
        <a href="{{ route('products.index') }}">Produk</a>
        <a href="{{ route('cart') }}">Cart</a>
        <a href="{{ route('checkout') }}">Checkout</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
</header>
