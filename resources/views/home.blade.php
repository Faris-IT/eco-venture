@extends('layouts.app')

@section('title', 'EcoVenture Indonesia — Sustainable Travel')

@section('content')

    <!-- ================= NAVBAR ================= -->
    <header class="navbar" id="navbar">
        <div class="container nav-container">

            <a href="#home" class="logo">
                <span class="logo-icon">🌿</span>
                <span>Eco<span>Venture</span></span>
            </a>

            <nav class="nav-menu" id="navMenu">
                <a href="#home" class="nav-link active">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#products" class="nav-link">Products</a>
                <a href="#gallery" class="nav-link">Gallery</a>
                <a href="#team" class="nav-link">Team</a>
                <a href="#contact" class="nav-link nav-contact">Contact</a>
            </nav>

            <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
                ☰
            </button>

        </div>
    </header>


    <!-- ================= HERO ================= -->
    <main>

        <section class="hero" id="home">

            <div class="hero-decoration decoration-one"></div>
            <div class="hero-decoration decoration-two"></div>

            <div class="container hero-container">

                <div class="hero-content">

                    <p class="eyebrow">
                        SUSTAINABLE TRAVEL
                    </p>

                    <h1>
                        Explore More,
                        <span>Leave Less.</span>
                    </h1>

                    <p class="hero-description">
                        Sustainable products designed to accompany every
                        journey while helping you care for the environment.
                    </p>

                    <div class="hero-buttons">
                        <a href="#products" class="btn btn-primary">
                            Explore Products
                            <span>→</span>
                        </a>

                        <a href="#about" class="btn btn-outline">
                            Our Story
                        </a>
                    </div>

                    <div class="hero-stats">

                        <div class="stat">
                            <strong>100%</strong>
                            <span>Eco Concept</span>
                        </div>

                        <div class="stat">
                            <strong>{{ $products->count() }}+</strong>
                            <span>Products</span>
                        </div>

                        <div class="stat">
                            <strong>2026</strong>
                            <span>Established</span>
                        </div>

                    </div>

                </div>


                <div class="hero-image-wrapper">

                    <div class="hero-image">
                        <img
                            src="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=1000&q=85"
                            alt="Nature landscape"
                        >

                        <div class="floating-card">
                            <div class="floating-icon">♻️</div>
                            <div>
                                <strong>Travel Sustainably</strong>
                                <span>Make every journey meaningful.</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>


        <!-- ================= WHY ECOVENTURE ================= -->
        <section class="section why-section">

            <div class="container">

                <div class="section-heading center">

                    <p class="eyebrow">
                        WHY ECOVENTURE?
                    </p>

                    <h2>
                        Small Choices,
                        <span>Big Impact.</span>
                    </h2>

                    <p>
                        We believe sustainable travel begins with simple,
                        responsible choices.
                    </p>

                </div>


                <div class="feature-grid">

                    <div class="feature-card">
                        <div class="feature-icon">🌿</div>
                        <h3>Eco-Friendly</h3>
                        <p>
                            Products designed with sustainability
                            and environmental awareness in mind.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">♻️</div>
                        <h3>Reusable</h3>
                        <p>
                            Encouraging reusable products to reduce
                            unnecessary waste during your journey.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">🏕️</div>
                        <h3>Travel Ready</h3>
                        <p>
                            Practical products created for travel,
                            outdoor activities, and everyday use.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">🌎</div>
                        <h3>Sustainable</h3>
                        <p>
                            Supporting a lifestyle that respects
                            nature and the places we explore.
                        </p>
                    </div>

                </div>

            </div>
        </section>


        <!-- ================= ABOUT PREVIEW ================= -->
        <section class="section about-section" id="about">

            <div class="container about-container">

                <div class="about-image">
                    <img
                        src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1000&q=85"
                        alt="Mountain landscape"
                    >

                    <div class="experience-card">
                        <strong>Explore</strong>
                        <span>Respect Nature</span>
                    </div>
                </div>


                <div class="about-content">

                    <p class="eyebrow">
                        ABOUT ECOVENTURE
                    </p>

                    <h2>
                        Travel With Purpose,
                        <span>Connect With Nature.</span>
                    </h2>

                    <p>
                        EcoVenture Indonesia is an eco-friendly tourism
                        company providing sustainable products for travel
                        and outdoor activities.
                    </p>

                    <p>
                        We want to help travelers make more responsible
                        choices while exploring the beauty of nature.
                    </p>


                    <div class="check-list">

                        <div>
                            <span>✓</span>
                            <p>Eco-friendly travel products</p>
                        </div>

                        <div>
                            <span>✓</span>
                            <p>Designed for outdoor activities</p>
                        </div>

                        <div>
                            <span>✓</span>
                            <p>Supporting sustainable tourism</p>
                        </div>

                    </div>

                    <a href="#contact" class="text-link">
                        Discover Our Story →
                    </a>

                </div>

            </div>

        </section>


        <!-- ================= PRODUCTS ================= -->
        <section class="section products-section" id="products">

            <div class="container">

                <div class="section-top">

                    <div class="section-heading">

                        <p class="eyebrow">
                            OUR PRODUCTS
                        </p>

                        <h2>
                            Ready For Your
                            <span>Next Adventure.</span>
                        </h2>

                    </div>

                    <a href="{{ route('products.index') }}" class="view-link">
                        View All Products →
                    </a>

                </div>


                <div class="product-grid">

                    @forelse ($featuredProducts as $product)

                        <article class="product-card">

                            <div class="product-image">

                                @if ($product->is_featured)
                                    <span class="product-badge">
                                        Popular
                                    </span>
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

                        <p>
                            No products available yet.
                        </p>

                    @endforelse

                </div>

            </div>
        </section>


        <!-- ================= ECO TOURISM ================= -->
        <section class="eco-section">

            <div class="container eco-container">

                <div class="eco-image">

                    <img
                        src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1000&q=85"
                        alt="Outdoor adventure"
                    >

                </div>


                <div class="eco-content">

                    <p class="eyebrow">
                        ECO TOURISM
                    </p>

                    <h2>
                        The Journey Matters
                        <span>As Much As The Destination.</span>
                    </h2>

                    <p>
                        Traveling allows us to discover incredible places.
                        EcoVenture encourages travelers to explore while
                        respecting the environment around them.
                    </p>

                    <a href="#gallery" class="btn btn-light">
                        Explore Our Journey →
                    </a>

                </div>

            </div>

        </section>


        <!-- ================= GALLERY ================= -->
        <section class="section gallery-section" id="gallery">

            <div class="container">

                <div class="section-heading center">

                    <p class="eyebrow">
                        OUR GALLERY
                    </p>

                    <h2>
                        Moments From
                        <span>The Journey.</span>
                    </h2>

                </div>


                <div class="gallery-filter">

                    <button class="filter-btn active" data-filter="all">
                        All
                    </button>

                    <button class="filter-btn" data-filter="product">
                        Products
                    </button>

                    <button class="filter-btn" data-filter="nature">
                        Nature
                    </button>

                    <button class="filter-btn" data-filter="adventure">
                        Adventure
                    </button>

                </div>


                <div class="gallery-grid">

                    @forelse ($galleries as $gallery)

                        <div
                            class="gallery-item {{ $loop->first ? 'large' : '' }}"
                            data-category="{{ strtolower($gallery->category ?? 'nature') === 'products' ? 'product' : strtolower($gallery->category ?? 'nature') }}"
                        >

                            <img
                                src="{{ asset('storage/' . $gallery->image) }}"
                                alt="{{ $gallery->title }}"
                            >

                        </div>

                    @empty

                        <p>
                            No gallery images available yet.
                        </p>

                    @endforelse

                </div>

            </div>
        </section>


        <!-- ================= TEAM ================= -->
        <section class="section team-section" id="team">

            <div class="container">

                <div class="section-heading center">

                    <p class="eyebrow">
                        OUR TEAM
                    </p>

                    <h2>
                        People Behind
                        <span>EcoVenture.</span>
                    </h2>

                </div>


                <div class="team-grid">

                    @forelse ($teams as $team)

                        <article class="team-card">

                            @if ($team->photo)
                                <img
                                    src="{{ asset('storage/' . $team->photo) }}"
                                    alt="{{ $team->name }}"
                                >
                            @else
                                <img
                                    src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=85"
                                    alt="{{ $team->name }}"
                                >
                            @endif

                            <div class="team-content">

                                <h3>
                                    {{ $team->name }}
                                </h3>

                                <p>
                                    {{ $team->position }}
                                </p>

                            </div>

                        </article>

                    @empty

                        <p>
                            No team members available yet.
                        </p>

                    @endforelse

                </div>

            </div>
        </section>


        <!-- ================= CONTACT ================= -->
        <section class="section contact-section" id="contact">

            <div class="container contact-container">

                <div class="contact-info">

                    <p class="eyebrow">
                        GET IN TOUCH
                    </p>

                    <h2>
                        Let's Start A
                        <span>Conversation.</span>
                    </h2>

                    <p>
                        Have questions about our products or want to
                        learn more about sustainable travel?
                        We would love to hear from you.
                    </p>


                    <div class="contact-details">

                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div>
                                <strong>Address</strong>
                                <p>Jawa barat, Indonesia</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">✉️</div>
                            <div>
                                <strong>Email</strong>
                                <p>pelajar.m.f@gmail.com</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">💬</div>
                            <div>
                                <strong>WhatsApp</strong>
                                <p>+62 895 3336 58151</p>
                            </div>
                        </div>

                    </div>

                </div>


                <div class="contact-form-wrapper">

                    <form
                        id="contactForm"
                        class="contact-form"
                        action="{{ route('contact.store') }}"
                        method="POST"
                    >
                        @csrf

                        <div class="form-group">

                            <label for="name">
                                Name
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Your name"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="email">
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="you@example.com"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="subject">
                                Subject
                            </label>

                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                placeholder="How can we help?"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="message">
                                Message
                            </label>

                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                placeholder="Write your message..."
                                required
                            ></textarea>

                        </div>


                        <button type="submit" class="btn btn-primary full-btn">
                            Send Message →
                        </button>

                        <p id="formMessage" class="form-message">
                            @if (session('success'))
                                {{ session('success') }}
                            @endif

                            @if ($errors->any())
                                {{ $errors->first() }}
                            @endif
                        </p>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- ================= FOOTER ================= -->
    <footer class="footer">

        <div class="container footer-grid">

            <div class="footer-brand">

                <a href="#home" class="logo footer-logo">
                    <span class="logo-icon">🌿</span>
                    <span>Eco<span>Venture</span></span>
                </a>

                <p>
                    Sustainable travel starts with
                    small responsible choices.
                </p>

            </div>


            <div class="footer-column">

                <h4>Quick Links</h4>

                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#products">Products</a>
                <a href="#gallery">Gallery</a>

            </div>


            <div class="footer-column">

                <h4>Company</h4>

                <a href="#team">Our Team</a>
                <a href="#contact">Contact</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms</a>

            </div>


            <div class="footer-column">

                <h4>Follow Us</h4>

                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">TikTok</a>

            </div>

        </div>


        <div class="footer-bottom">

            <div class="container footer-bottom-content">

                <p>
                    © 2026 EcoVenture Indonesia. All rights reserved.
                </p>

                <p>
                    Explore More, Leave Less.
                </p>

            </div>

        </div>

    </footer>

@endsection