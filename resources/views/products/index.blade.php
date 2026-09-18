@extends('layouts.app')

@section('title', 'All Products — EcoVenture Indonesia')

@section('content')

<section class="products-page">

    <div class="container">

        <div class="products-page-header">

            <a
                href="{{ route('home') }}#products"
                class="back-link"
            >
                ← Back to Home
            </a>

            <p class="section-label">
                ECO PRODUCTS
            </p>

            <h1>All Products</h1>

            <p class="products-page-description">
                Discover our complete collection of sustainable products
                for travel and everyday life.
            </p>

        </div>


        {{-- Search & Filter --}}

        <form
            action="{{ route('products.index') }}"
            method="GET"
            class="product-filter-form"
        >

            <div class="product-search">

                <label for="search">
                    Search Product
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search product name..."
                >

            </div>


            <div class="product-category-filter">

                <label for="category">
                    Category
                </label>

                <select
                    id="category"
                    name="category"
                >

                    <option value="">
                        All Categories
                    </option>

                    @foreach ($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(request('category') == $category->id)
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="product-filter-actions">

                <button
                    type="submit"
                    class="product-filter-btn"
                >
                    Search →
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="product-reset-btn"
                >
                    Reset
                </a>

            </div>

        </form>


        {{-- Result Information --}}

        <div class="products-result-info">

            <p>

                Showing
                <strong>{{ $products->firstItem() ?? 0 }}</strong>
                –
                <strong>{{ $products->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $products->total() }}</strong>
                products

                @if (request('search'))

                    for
                    <strong>
                        "{{ request('search') }}"
                    </strong>

                @endif

            </p>

        </div>


        {{-- Product Grid --}}

        <div class="product-grid">

            @forelse ($products as $product)

                <article class="product-card">

                    <div class="product-image">

                        @if ($product->is_featured)
                            <span class="product-badge">Popular</span>
                        @endif

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <img
                                src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=85"
                                alt="{{ $product->name }}"
                            >
                        @endif

                    </div>

                    <div class="product-content">

                        <p class="product-category">
                            {{ $product->category?->name ?? 'Eco Product' }}
                        </p>

                        <h3>{{ $product->name }}</h3>

                        <p>
                            {{ $product->description ?? 'Sustainable product for travel and everyday use.' }}
                        </p>

                        <div class="product-bottom">

                            <strong>
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </strong>

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="detail-btn"
                            >
                                View →
                            </a>

                        </div>

                    </div>

                </article>

            @empty

                <p>No products available yet.</p>

            @endforelse

        </div>

        {{-- Pagination --}}

        @if ($products->hasPages())

            <div class="products-pagination">

                {{ $products->links() }}

            </div>

        @endif

    </div>

</section>

@endsection