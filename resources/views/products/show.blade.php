@extends('layouts.app')

@section('title', $product->name . ' — EcoVenture Indonesia')

@section('content')

<section class="product-detail-section">

    <div class="container">

        <a href="{{ route('home') }}#products" class="back-link">
            ← Back to Products
        </a>

        <div class="product-detail">

            <div class="product-detail-image">

                @if ($product->image)

                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                    >

                @else

                    <img
                        src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=1000&q=85"
                        alt="{{ $product->name }}"
                    >

                @endif

            </div>

            <div class="product-detail-content">

                <p class="product-category">
                    {{ $product->category?->name ?? 'Eco Product' }}
                </p>

                <h1>{{ $product->name }}</h1>

                @if ($product->is_featured)
                    <span class="detail-badge">Featured Product</span>
                @endif

                <div class="product-detail-price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="product-description">

                    <p>
                        {{ $product->description ?? 'Sustainable product for travel and everyday use.' }}
                    </p>

                </div>

                <div class="product-detail-info">

                    <div>
                        <span>Category</span>
                        <strong>
                            {{ $product->category?->name ?? 'Eco Product' }}
                        </strong>
                    </div>

                    <div>
                        <span>Product</span>
                        <strong>{{ $product->name }}</strong>
                    </div>

                </div>

                <a href="{{ route('home') }}#contact" class="detail-contact-btn">
                    Contact Us →
                </a>

            </div>

        </div>

    </div>

</section>


@if ($relatedProducts->count())

<section class="related-products-section">

    <div class="container">

        <div class="section-heading">

            <p class="section-label">
                YOU MAY ALSO LIKE
            </p>

            <h2>Related Products</h2>

        </div>

        <div class="products-grid">

            @foreach ($relatedProducts as $related)

                <article class="product-card">

                    <div class="product-image">

                        @if ($related->is_featured)
                            <span class="product-badge">Popular</span>
                        @endif

                        @if ($related->image)

                            <img
                                src="{{ asset('storage/' . $related->image) }}"
                                alt="{{ $related->name }}"
                            >

                        @else

                            <img
                                src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=85"
                                alt="{{ $related->name }}"
                            >

                        @endif

                    </div>

                    <div class="product-content">

                        <p class="product-category">
                            {{ $related->category?->name ?? 'Eco Product' }}
                        </p>

                        <h3>{{ $related->name }}</h3>

                        <p>
                            {{ $related->description ?? 'Sustainable product for travel and everyday use.' }}
                        </p>

                        <div class="product-bottom">

                            <strong>
                                Rp {{ number_format($related->price, 0, ',', '.') }}
                            </strong>

                            <a
                                href="{{ route('products.show', $related->slug) }}"
                                class="detail-btn"
                            >
                                View →
                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

@endif

@endsection