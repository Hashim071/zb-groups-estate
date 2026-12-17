@extends('layouts.public_layout')
@section('content')
    <!-- Main area start -->
    <main>
        <!-- Hero section start -->
        <section class="ep-banner-section-two bg-control position-relative">
            <div class="overlay">
                <div class="container position-relative">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="img img-one position-relative">
                                <div class="banner-text text-center text-lg-start mb-5 mb-lg-0">
                                    <h3 class="banner-title heading-one split-text right">Find Your Ideal Property
                                        With Z&amp;B Groups
                                    </h3>
                                </div>
                                <img src="{{ asset('home/assets/img/md-roofer.webp') }}" alt="banner-2-img"
                                    class="img-fluid w-100" style="border-radius: 100px 100px 7px 7px !important;">
                                <div class="since tertiary-bg rounded-pill position-absolute start-50 translate-middle-x">
                                    <div class="since-img w-100 h-100 rounded-pill">
                                    </div>
                                    <img src="{{ asset('home/assets/img/icons/since-icon.svg') }}" alt="since-icon"
                                        class="position-absolute top-50 start-50 translate-middle">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="banner-content text-center text-lg-start">
                                <p>Trusted real estate advisory for residential homes, plots, and commercial spaces. We
                                    guide you from property shortlisting and site visits to fair valuation and smooth
                                    documentation, with clear advice and zero hidden hassle.</p>
                                <div
                                    class="d-flex justify-content-center justify-content-lg-start pt-30 align-items-center gap-4 position-relative z-1">
                                    <a href="#"
                                        class="theme-btn border-btn border-black d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                        Get Started
                                        <span class="theme-btn-icon">
                                            <svg class="su-arrow-svg-top-right" width="10" height="10"
                                                viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                    fill="currentColor"></path>
                                                <path
                                                    d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                    fill="currentColor"></path>
                                            </svg>
                                        </span>
                                    </a>
                                    <div
                                        class="play-video style2 d-flex justify-content-center justify-content-md-start align-items-center">
                                        <a href="https://www.youtube.com/watch?v=PkkV1vLHUvQ" class="vidplay">
                                            <div
                                                class="icon ripple position-relative flex-shrink-0 d-flex align-items-center justify-content-center rounded-pill">
                                                <i class="fa-solid fa-play"></i>
                                            </div>
                                        </a>
                                        <span class="heading-six video-title ms-3">Watch Video</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="img img-two">
                                <img src="{{ asset('home/assets/img/top-right.png') }}" alt="banner-2-img"
                                    class="img-fluid w-100" style="border-radius: 90px 90px 7px 7px !important;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero section end -->

        <!-- Services section start -->
        <section class="ep-services-section style2 pb-120">
            <div class="container">
                <div class="row g-3 pb-50 text-center text-lg-start">
                    <div class="col-lg-7">
                        <div class="section-title mb-0">
                            <span class="sub-title primary text-uppercase position-relative d-inline-block pb-4">OUR
                                SERVICES
                            </span>
                            <h2 class="heading-two split-text right">Comprehensive Real Estate Services in Islamabad &amp;
                                Surrounding Areas
                            </h2>
                        </div>
                    </div>
                    <div class="col-lg-5 align-self-center align-self-lg-end">
                        <div
                            class="services-slider-arrows d-flex align-items-center justify-content-center justify-content-lg-end gap-3">
                            <div class="swiper-button-prev rounded-pill d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-arrow-left"></i>
                            </div>
                            <div class="swiper-button-next rounded-pill d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper services-slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="service-item-2 rounded-10 tertiary-bg">
                                <div class="icon">
                                    <img src="{{ asset('home/assets/img/icons/service-2-icon-1.svg') }}"
                                        alt="Property Sales & Purchase">
                                </div>
                                <div class="text">
                                    <h3 class="title heading-five pt-15 pb-20">
                                        <a href="#properties" class="d-block w-100">
                                            Property Sales &amp; Purchase
                                        </a>
                                    </h3>
                                    <p>Buy or sell verified houses, plots, and commercial units with fair valuation and
                                        transparent negotiation.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-2 rounded-10 secondary-bg">
                                <div class="icon">
                                    <img src="{{ asset('home/assets/img/icons/service-2-icon-2.svg') }}"
                                        alt="Rental & Leasing">
                                </div>
                                <div class="text">
                                    <h3 class="title heading-five pt-15 pb-20">
                                        <a href="#properties" class="d-block w-100">
                                            Rental &amp; Leasing
                                        </a>
                                    </h3>
                                    <p>Find vetted tenants or ideal rental homes, portions, and offices with clear lease
                                        terms.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-2 rounded-10 primary-bg">
                                <div class="icon">
                                    <img src="{{ asset('home/assets/img/icons/service-2-icon-3.svg') }}"
                                        alt="Investment Advisory">
                                </div>
                                <div class="text">
                                    <h3 class="title heading-five pt-15 pb-20">
                                        <a href="#contact" class="d-block w-100">
                                            Investment Advisory
                                        </a>
                                    </h3>
                                    <p>Data-driven guidance on high-growth sectors, market trends, and long-term capital
                                        returns.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-2 rounded-10 tertiary-bg">
                                <div class="icon">
                                    <img src="{{ asset('home/assets/img/icons/service-2-icon-1.svg') }}"
                                        alt="Property Valuation">
                                </div>
                                <div class="text">
                                    <h3 class="title heading-five pt-15 pb-20">
                                        <a href="#contact" class="d-block w-100">
                                            Property Valuation
                                        </a>
                                    </h3>
                                    <p>Accurate market price assessments based on location, plot size, amenities, and
                                        recent comparables.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-2 rounded-10 secondary-bg">
                                <div class="icon">
                                    <img src="{{ asset('home/assets/img/icons/service-2-icon-2.svg') }}"
                                        alt="Documentation & Transfer">
                                </div>
                                <div class="text">
                                    <h3 class="title heading-five pt-15 pb-20">
                                        <a href="#contact" class="d-block w-100">
                                            Documentation &amp; Transfer
                                        </a>
                                    </h3>
                                    <p>End-to-end support for file verification, token agreements, society approvals, and
                                        transfers.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-2 rounded-10 primary-bg">
                                <div class="icon">
                                    <img src="{{ asset('home/assets/img/icons/service-2-icon-3.svg') }}"
                                        alt="Property Management">
                                </div>
                                <div class="text">
                                    <h3 class="title heading-five pt-15 pb-20">
                                        <a href="#contact" class="d-block w-100">
                                            Property Management
                                        </a>
                                    </h3>
                                    <p>Hassle-free tenant coordination, maintenance oversight, and rent tracking for
                                        property owners.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Services section end -->

        <!-- Property section start -->
        <section class="ep-project-two-section pt-120 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="section-title text-center">
                            <span class="sub-title primary text-uppercase position-relative d-inline-block pb-4">
                                Exclusive Listings
                            </span>
                            <h2 class="heading-two split-text right">Featured Properties & Real Estate</h2>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse($properties as $property)
                        @php
                            $whatsappNumber = '923055965194';
                            $message =
                                "Hello, I am interested in your property: {$property->title} (ID: {$property->id}) - Price: PKR " .
                                number_format($property->price);
                            $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

                            $firstImage = $property->images->first()?->image;
                            $imagePath = $firstImage
                                ? asset('uploads/properties/' . $firstImage)
                                : asset('home/assets/img/default-property.webp');

                            $detailUrl = route('property.show', $property->id);
                        @endphp

                        <div class="col-lg-6 col-md-6">
                            <div class="project-two-item">
                                <!-- Card Image with Native Theme Overlay & Badges -->
                                <div class="img position-relative overflow-hidden">
                                    <a href="{{ $detailUrl }}" class="d-block w-100">
                                        <img src="{{ $imagePath }}" alt="{{ $property->title }}"
                                            class="img-fluid w-100">
                                        <div
                                            class="overlay position-absolute top-50 start-50 w-100 h-100 d-flex align-items-center justify-content-center">
                                            <span
                                                class="arrow-icon secondary-bg d-flex align-items-center flex-shrink-0 justify-content-center rounded-pill">
                                                <span class="btn-icon">
                                                    <svg width="57" height="56" viewBox="0 0 57 56"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M46.336 13.217V30.1876C46.4023 31.8449 45.0101 33.237 43.3529 33.1707C41.6956 33.237 40.3035 31.8449 40.3698 30.1876L40.3035 20.4428L15.7757 44.9706C14.5825 46.1638 12.7263 46.1638 11.5331 44.9706C10.2735 43.711 10.3398 41.9212 11.5331 40.7279L36.0608 16.2002H26.3823C24.725 16.2664 23.3329 14.8743 23.3992 13.217C23.3329 11.5598 24.725 10.1677 26.3823 10.2339H43.3529C45.0101 10.1677 46.4023 11.5598 46.336 13.217Z"
                                                            fill="currentColor"></path>
                                                    </svg>
                                                </span>
                                            </span>
                                        </div>
                                    </a>

                                    <!-- Property Type Badge -->
                                    <div class="position-absolute top-0 start-0 m-3" style="z-index: 5;">
                                        <span
                                            class="badge bg-dark text-uppercase px-3 py-2 rounded-pill fw-semibold shadow-sm">
                                            {{ $property->type }}
                                        </span>
                                    </div>

                                    <!-- WhatsApp Direct Chat Button -->
                                    <div class="position-absolute top-0 end-0 m-3" style="z-index: 5;">
                                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                                            data-no-ajax
                                            class="btn btn-success btn-sm rounded-pill shadow px-3 py-2 d-flex align-items-center text-white fw-medium"
                                            onclick="event.stopPropagation();" title="Inquire on WhatsApp">
                                            <i class="fab fa-whatsapp fs-5 me-1"></i> <span>WhatsApp</span>
                                        </a>
                                    </div>

                                    <!-- Price Tag -->
                                    <div class="position-absolute bottom-0 start-0 m-3" style="z-index: 5;">
                                        <span
                                            class="badge bg-primary text-white fs-6 px-3 py-2 shadow-sm rounded-3 fw-bold">
                                            PKR {{ number_format($property->price) }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Native Theme Text Block Below Image -->
                                <div class="text pt-3">
                                    <div class="d-flex justify-content-between align-items-center text-muted small mb-2">
                                        <span>
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                            {{ Str::limit($property->location, 45) }}
                                        </span>
                                        @if ($property->category)
                                            <span class="badge bg-light text-primary border">
                                                {{ $property->category->name }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="heading-five title">
                                        <a href="{{ $detailUrl }}" class="text-decoration-none">
                                            {{ $property->title }}
                                        </a>
                                    </h3>

                                    @if ($property->description)
                                        <p class="mb-3">{{ Str::limit(strip_tags($property->description), 130) }}</p>
                                    @endif

                                    <!-- Property Specs Bar -->
                                    <div
                                        class="d-flex flex-wrap align-items-center gap-3 text-muted small border-top pt-2">
                                        <span>
                                            <i class="fas fa-bed text-primary me-1"></i>
                                            <strong class="text-dark">{{ $property->bedrooms ?? 0 }}</strong> Beds
                                        </span>
                                        <span>•</span>
                                        <span>
                                            <i class="fas fa-bath text-primary me-1"></i>
                                            <strong class="text-dark">{{ $property->bathrooms ?? 0 }}</strong> Baths
                                        </span>
                                        <span>•</span>
                                        <span>
                                            <i class="fas fa-vector-square text-primary me-1"></i>
                                            <strong class="text-dark">{{ $property->area ?? 'N/A' }}</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="p-5 bg-white rounded-4 shadow-sm border">
                                <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                <h4 class="text-dark fw-bold">No Properties Available</h4>
                                <p class="text-muted mb-0">Check back later or explore other categories for new listings.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        <!-- Property section end -->

        <!-- About section start -->
        <section class="ep-about-section gray-bg pt-120">
            <div class="container position-relative">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="section-title">
                            <span class="sub-title primary text-uppercase position-relative d-inline-block pb-4">About
                                Us</span>
                            <h2 class="heading-two split-text right">Trusted Real Estate Advisory &amp; Property Solutions
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3">
                        <div class="about-tabs bg-white rounded-20">
                            <ul class="nav nav-pills mb-3" id="about-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="tab-one-tab" data-bs-toggle="pill"
                                        data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one"
                                        aria-selected="true">
                                        <img src="{{ asset('home/assets/img/icons/about-info-icon-1.svg') }}"
                                            alt="Residential Properties">
                                        <span class="d-block">Residential Properties</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tab-two-tab" data-bs-toggle="pill"
                                        data-bs-target="#tab-two" type="button" role="tab" aria-controls="tab-two"
                                        aria-selected="false">
                                        <img src="{{ asset('home/assets/img/icons/about-info-icon-2.svg') }}"
                                            alt="Commercial Spaces">
                                        <span class="d-block">Commercial Spaces</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tab-three-tab" data-bs-toggle="pill"
                                        data-bs-target="#tab-three" type="button" role="tab"
                                        aria-controls="tab-three" aria-selected="false">
                                        <img src="{{ asset('home/assets/img/icons/about-info-icon-3.svg') }}"
                                            alt="Plots & Investments">
                                        <span class="d-block">Plots &amp; Investments</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tab-four-tab" data-bs-toggle="pill"
                                        data-bs-target="#tab-four" type="button" role="tab"
                                        aria-controls="tab-four" aria-selected="false">
                                        <img src="{{ asset('home/assets/img/icons/about-info-icon-4.svg') }}"
                                            alt="Property Management">
                                        <span class="d-block">Property Management</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="about-content ps-xxl-5">
                            <div class="tab-content" id="about-tabContent">
                                <!-- Tab 1: Residential Properties -->
                                <div class="tab-pane fade show active" id="tab-one" role="tabpanel"
                                    aria-labelledby="tab-one-tab" tabindex="0">
                                    <div class="img pb-30">
                                        <img src="{{ asset('home/assets/img/about-us/about-us.jpg') }}"
                                            alt="Residential Properties"
                                            class="img-fluid w-100 overflow-hidden rounded-20" height="310px">
                                    </div>
                                    <div class="text">
                                        <p>Z&amp;B Groups Estate Agency connects families and homebuyers with verified
                                            houses, modern apartments, and luxury villas. Our dedicated advisors guide you
                                            through every step—from property shortlisting and site visits to price
                                            negotiation and transparent transfer.</p>
                                        <ul class="list-info pt-30 list-unstyled pb-20">
                                            <li>Verified residential houses, upper/lower portions, and apartments for sale
                                                and rent.</li>
                                            <li>Guided on-site property tours with honest market valuation and area
                                                insights.</li>
                                            <li>Complete documentation, token/bayana, and transfer assistance with zero
                                                hidden charges.</li>
                                        </ul>
                                        <a href="#properties"
                                            class="theme-btn border-btn d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                            Explore Listings
                                            <span class="theme-btn-icon">
                                                <svg class="su-arrow-svg-top-right" width="10" height="10"
                                                    viewBox="0 0 10 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Tab 2: Commercial Spaces -->
                                <div class="tab-pane fade" id="tab-two" role="tabpanel" aria-labelledby="tab-two-tab"
                                    tabindex="0">
                                    <div class="img pb-30">
                                        <img src="{{ asset('home/assets/img/about-us/about-img.png') }}"
                                            alt="Commercial Spaces" class="img-fluid w-100 overflow-hidden rounded-20">
                                    </div>
                                    <div class="text">
                                        <p>Whether you are launching a retail outlet, corporate office, or commercial plaza
                                            investment, Z&amp;B Groups Estate Agency helps businesses secure high-footfall
                                            commercial properties with strong rental yields and long-term appreciation.</p>
                                        <ul class="list-info pt-30 list-unstyled pb-20">
                                            <li>Prime shops, corporate offices, plazas, and commercial floors in key
                                                business hubs.</li>
                                            <li>Rental yield assessment and location footfall analysis before you commit.
                                            </li>
                                            <li>Structured commercial lease agreements and smooth ownership transfers.</li>
                                        </ul>
                                        <a href="#properties"
                                            class="theme-btn border-btn d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                            Explore Listings
                                            <span class="theme-btn-icon">
                                                <svg class="su-arrow-svg-top-right" width="10" height="10"
                                                    viewBox="0 0 10 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Tab 3: Plots & Investments -->
                                <div class="tab-pane fade" id="tab-three" role="tabpanel"
                                    aria-labelledby="tab-three-tab" tabindex="0">
                                    <div class="img pb-30">
                                        <img src="{{ asset('home/assets/img/about-us/about-img.png') }}"
                                            alt="Plots and Investments"
                                            class="img-fluid w-100 overflow-hidden rounded-20">
                                    </div>
                                    <div class="text">
                                        <p>Build your future home or grow your real estate portfolio with verified
                                            residential and commercial plots. We evaluate society approvals, development
                                            status, and resale potential so your capital stays secure.</p>
                                        <ul class="list-info pt-30 list-unstyled pb-20">
                                            <li>Possession and non-possession plots across approved housing societies.</li>
                                            <li>Thorough file, allotment letter, and NOC verification prior to purchase.
                                            </li>
                                            <li>Data-backed investment guidance for short-term gains and long-term holding.
                                            </li>
                                        </ul>
                                        <a href="#properties"
                                            class="theme-btn border-btn d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                            Explore Listings
                                            <span class="theme-btn-icon">
                                                <svg class="su-arrow-svg-top-right" width="10" height="10"
                                                    viewBox="0 0 10 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Tab 4: Property Management -->
                                <div class="tab-pane fade" id="tab-four" role="tabpanel" aria-labelledby="tab-four-tab"
                                    tabindex="0">
                                    <div class="img pb-30">
                                        <img src="{{ asset('home/assets/img/about-us/about-img.png') }}"
                                            alt="Property Management" class="img-fluid w-100 overflow-hidden rounded-20">
                                    </div>
                                    <div class="text">
                                        <p>For local and overseas property owners, Z&amp;B Groups Estate Agency offers
                                            end-to-end rental and asset management—keeping your property occupied with
                                            vetted tenants and maintained without daily hassle.</p>
                                        <ul class="list-info pt-30 list-unstyled pb-20">
                                            <li>Tenant screening, background verification, and legally sound rent
                                                agreements.</li>
                                            <li>Regular property inspections, maintenance coordination, and rent collection
                                                tracking.</li>
                                            <li>Dedicated support for overseas Pakistanis managing assets remotely.</li>
                                        </ul>
                                        <a href="#contact"
                                            class="theme-btn border-btn d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                            Contact Advisory Team
                                            <span class="theme-btn-icon">
                                                <svg class="su-arrow-svg-top-right" width="10" height="10"
                                                    viewBox="0 0 10 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="shapes d-none d-lg-block">
                    <img class="shape-1" src="{{ asset('home/assets/img/shape/about-shape-1.png') }}" alt="about-shape">
                    <img class="shape-2" src="{{ asset('home/assets/img/shape/about-shape-2.png') }}" alt="about-shape">
                </div>
            </div>
        </section>
        <!-- About section end -->

        <!-- Faq section start -->
        <section class="ep-faq-section pt-120">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="faq-text pe-xxl-5 position-relative">
                            <div class="section-title mb-4">
                                <span class="sub-title primary text-uppercase position-relative d-inline-block pb-4">ASK
                                    QUESTIONS</span>
                                <h2 class="heading-two split-text right">Frequently Asked Property Questions</h2>
                            </div>
                            <p>Buying, selling, or renting a property involves important decisions. Explore answers to
                                common questions about listings, site visits, documentation, and pricing with Z&amp;B Groups
                                Estate Agency.</p>
                            <div class="pt-40">
                                <a href="#contact"
                                    class="theme-btn d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                    Contact Us
                                    <span class="theme-btn-icon">
                                        <svg class="su-arrow-svg-top-right" width="10" height="10"
                                            viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                fill="currentColor"></path>
                                            <path
                                                d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                            <div class="shape">
                                <img src="{{ asset('home/assets/img/shape/faq-shape.png') }}" alt="faq-shape">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="faq-main">
                            <div class="faq-body">
                                <div class="accordion" id="accordionExample">
                                    <div class="accordion-item active">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                <span class="sl">01.</span>
                                                How can I schedule a site visit for a listed property?
                                                <span class="arrow-icon d-flex align-items-center justify-content-center">
                                                    <span class="plus">
                                                        <img src="{{ asset('home/assets/img/icons/plus.png') }}"
                                                            alt="plus">
                                                    </span>
                                                    <span class="minus">
                                                        <img src="{{ asset('home/assets/img/icons/minus.png') }}"
                                                            alt="minus">
                                                    </span>
                                                </span>
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Open any property listing and click the WhatsApp consultation button or
                                                    contact our team directly with the Property ID. We arrange guided
                                                    on-site visits at your preferred date and time.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                aria-expanded="false" aria-controls="collapseTwo">
                                                <span class="sl">02.</span>
                                                Are the property listings and documents verified?
                                                <span class="arrow-icon d-flex align-items-center justify-content-center">
                                                    <span class="plus">
                                                        <img src="{{ asset('home/assets/img/icons/plus.png') }}"
                                                            alt="plus">
                                                    </span>
                                                    <span class="minus">
                                                        <img src="{{ asset('home/assets/img/icons/minus.png') }}"
                                                            alt="minus">
                                                    </span>
                                                </span>
                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Yes. Every residential and commercial listing on Z&amp;B Groups Estate
                                                    Agency goes through ownership, allotment, and title verification before
                                                    being published so you can invest with complete confidence.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                                aria-expanded="false" aria-controls="collapseThree">
                                                <span class="sl">03.</span>
                                                Do you handle both property sales and rental agreements?
                                                <span class="arrow-icon d-flex align-items-center justify-content-center">
                                                    <span class="plus">
                                                        <img src="{{ asset('home/assets/img/icons/plus.png') }}"
                                                            alt="plus">
                                                    </span>
                                                    <span class="minus">
                                                        <img src="{{ asset('home/assets/img/icons/minus.png') }}"
                                                            alt="minus">
                                                    </span>
                                                </span>
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Yes, we assist buyers, sellers, landlords, and tenants across houses,
                                                    plots, apartments, and commercial spaces—managing price negotiation,
                                                    token/bayana documentation, and final transfer or lease agreements.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                                aria-expanded="false" aria-controls="collapseFour">
                                                <span class="sl">04.</span>
                                                Can I list my own property for sale or rent with Z&amp;B Groups?
                                                <span class="arrow-icon d-flex align-items-center justify-content-center">
                                                    <span class="plus">
                                                        <img src="{{ asset('home/assets/img/icons/plus.png') }}"
                                                            alt="plus">
                                                    </span>
                                                    <span class="minus">
                                                        <img src="{{ asset('home/assets/img/icons/minus.png') }}"
                                                            alt="minus">
                                                    </span>
                                                </span>
                                            </button>
                                        </h2>
                                        <div id="collapseFour" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Absolutely. Reach out to our advisory team with your property location,
                                                    size, and demand price. We evaluate the market value, capture
                                                    high-quality visuals, and connect you with serious buyers or tenants.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Faq section end -->

        <!-- Counter section start -->
        <div class="ep-counter-section-two secondary-bg mt-120">
            <div class="container">
                <div class="row g-4 text-center align-items-center">
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="counter-item">
                            <span class="heading-one">
                                <span class="odometer" data-count="40"></span>mi
                            </span>
                            <span class="heading-six">Areas we Cover</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="counter-item">
                            <span class="heading-one">
                                <span class="odometer" data-count="5"></span>+
                            </span>
                            <span class="heading-six">Awards</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="counter-item">
                            <span class="heading-one">
                                <span class="odometer" data-count="8"></span>+
                            </span>
                            <span class="heading-six">Complete Project</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="counter-item border-0">
                            <span class="heading-one">
                                <span class="odometer" data-count="16"></span>+
                            </span>
                            <span class="heading-six">Clients Reviews</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="counter-shape">
                <img src="home/assets/img/icons/star-icon.png" alt="star-icon">
            </div>
        </div>
        <!-- Counter section end -->

        <!-- Testimonial section start -->
        <section class="ep-testimonial-two-section py-120">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="testimonial-left">
                            <div class="swiper big-image-slider mb-4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="{{ asset('home/assets/img/meggie.png') }}" alt="Ayesha Tariq">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('home/assets/img/zak.png') }}" alt="Usman Farooq">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('home/assets/img/keith.png') }}" alt="Kamran Siddiqui">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper thumb-slider">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="{{ asset('home/assets/img/meggie.png') }}" alt="Ayesha Tariq">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('home/assets/img/zak.png') }}" alt="Usman Farooq">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('home/assets/img/keith.png') }}" alt="Kamran Siddiqui">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8">
                        <div class="testimonial-right position-relative text-center text-lg-start">
                            <div class="swiper testimonial-two-slider">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <h2 class="heading-two mb-20">Clients Testimonial</h2>
                                        <p>
                                            Z&amp;B Groups helped our family find a verified 10-marla house without any
                                            stress. Their communication was clear from day one—they arranged multiple
                                            site visits on time, negotiated a fair market price, and handled the entire
                                            transfer smoothly.
                                        </p>
                                        <div class="author">
                                            <h3 class="heading-five">Ayesha Tariq</h3>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <h2 class="heading-two mb-20">Clients Testimonial</h2>
                                        <p>
                                            Highly trustworthy estate agency. They verified all plot documents and NOC
                                            details before I committed my investment, and secured a prime commercial
                                            unit with strong rental potential. Truly transparent dealing throughout.
                                        </p>
                                        <div class="author">
                                            <h3 class="heading-five">Usman Farooq</h3>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <h2 class="heading-two mb-20">Clients Testimonial</h2>
                                        <p>
                                            As an overseas property owner, finding reliable tenants used to be difficult.
                                            Z&amp;B Groups leased out my apartment within two weeks, drafted a solid
                                            agreement, and kept me updated at every step.
                                        </p>
                                        <div class="author">
                                            <h3 class="heading-five">Kamran Siddiqui</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial-shape">
                                <img src="{{ asset('home/assets/img/testimonial/testimonial-shape.png') }}"
                                    alt="testimonial-shape">
                            </div>
                            <div class="testimonial-navigation d-flex justify-content-end gap-3 mt-4">
                                <div class="prev-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-left">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l14 0" />
                                        <path d="M5 12l4 4" />
                                        <path d="M5 12l4 -4" />
                                    </svg>
                                </div>
                                <div class="next-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-right">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l14 0" />
                                        <path d="M15 16l4 -4" />
                                        <path d="M15 8l4 4" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Testimonial section end -->

        <!-- Messages section start -->
        <section class="ep-messages-section style2 pt-120 border-0" id="contact">
            <div class="container">
                <div class="row g-4">
                    <div class="col-xl-6">
                        <div class="contact-info pe-xxl-4 pe-xl-0">
                            <div class="section-title mb-3">
                                <span
                                    class="sub-title primary text-uppercase position-relative d-inline-block pb-2">Contact
                                    Us
                                </span>
                                <h2 class="heading-two split-text right">PROPERTY ADVISORY? <br>
                                    Speak With Our Team</h2>
                            </div>
                            <p>Looking to buy, sell, rent, or schedule a site visit? Share your requirements with us and our
                                real estate advisors will get back to you promptly.</p>
                            <div class="row g-4 pt-30">
                                <div class="col-lg-6">
                                    <div class="contact-info-item rounded-20">
                                        <p class="mb-1">Address</p>
                                        <span class="heading-six">Z&amp;B Groups Estate Agency, Islamabad /
                                            Rawalpindi</span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="contact-info-item rounded-20">
                                        <p class="mb-1">E-mail</p>
                                        <span class="heading-six">info@zbgroupsestate.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact-form rounded-20 gray-bg border-0">
                            <h3 class="heading-three pb-5">Send A <span>Message</span></h3>

                            @if ($errors->any())
                                <div class="alert alert-danger rounded-3 mb-4">
                                    <ul class="mb-0 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="frontendInquiryForm" action="{{ route('inquiries.store') }}" method="POST"
                                data-no-ajax>
                                @csrf
                                @if (isset($property) && !empty($property->id))
                                    <input type="hidden" name="property_id" value="{{ $property->id }}">
                                @endif

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <input type="text" name="name" value="{{ old('name') }}"
                                                class="form-control shadow-none" placeholder="Name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                class="form-control shadow-none" placeholder="E-mail" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <input type="text" name="phone" value="{{ old('phone') }}"
                                                class="form-control shadow-none" placeholder="Your Number" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input-group">
                                            <textarea name="message" placeholder="Message" class="form-control shadow-none textarea" required>{{ old('message') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" id="inquirySubmitBtn"
                                            class="theme-btn d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn border-0">
                                            Send A Message
                                            <span class="theme-btn-icon">
                                                <svg class="su-arrow-svg-top-right" width="10" height="10"
                                                    viewBox="0 0 10 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                    <path
                                                        d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Message Delivered Modal -->
        <div class="modal fade" id="inquiryDeliveredModal" tabindex="-1" aria-labelledby="inquiryDeliveredModalLabel"
            aria-hidden="true" data-flash-message="{{ session('inquiry_submitted') }}">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-20 border-0 shadow">
                    <div class="modal-body text-center p-4 p-md-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                            style="width: 64px; height: 64px; background-color: rgba(255, 71, 77, 0.12); color: rgb(255, 71, 77);">
                            <i class="fas fa-check-circle fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-2" id="inquiryDeliveredModalLabel">Message Delivered</h4>
                        <p class="text-muted mb-4" id="inquiryDeliveredModalText">
                            {{ session('inquiry_submitted', 'Your message has been delivered! Our team will contact you shortly.') }}
                        </p>
                        <button type="button" class="btn px-4 py-2 rounded-pill text-white fw-semibold"
                            style="background-color: rgb(255, 71, 77);" data-bs-dismiss="modal">
                            OK, Got It
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages section end -->

    </main>
    <!-- Main area end -->

    <!-- Back to top button start -->
    <button class="scroll-to-top position-fixed">
        <i class="fas fa-chevron-up"></i>
    </button>
    <!-- Back to top button end -->
@endsection
