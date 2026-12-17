@extends('layouts.public_layout')

@section('title', $property->title)
@section('meta_description', Str::limit(strip_tags($property->description), 155))

@section('content')
    <!-- Page Header / Breadcrumb Section -->
    <section class="ep-breadcrumb-section gray-bg pt-120 pb-60 border-bottom">
        <div class="container">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <div class="section-title mb-0">
                        <span class="sub-title primary text-uppercase position-relative d-inline-block pb-3 fw-bold">
                            {{ $property->category->name ?? 'Exclusive Property' }} • For {{ $property->type }}
                        </span>
                        <h1 class="heading-two split-text right mb-2">{{ $property->title }}</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>{{ $property->location }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-inline-block bg-white px-4 py-3 rounded-20 shadow-sm border mb-2">
                        <span class="text-muted small d-block">Demand Price</span>
                        <span class="heading-four fw-bold text-primary mb-0">
                            PKR {{ number_format($property->price) }}
                        </span>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-lg-end mb-0 small">
                            <li class="breadcrumb-item">
                                <a href="{{ url('/') }}" class="text-decoration-none text-dark">Home</a>
                            </li>
                            <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">
                                Listing #{{ $property->id }}
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Property Detail Main Section -->
    <section class="ep-about-section pt-90 pb-90">
        <div class="container">
            <div class="row g-5">

                <!-- Left Column: Gallery, Specs & Description -->
                <div class="col-lg-8">
                    @php
                        $firstImage = $property->images->first()?->image;
                        $mainImage = $firstImage
                            ? asset('uploads/properties/' . $firstImage)
                            : asset('home/assets/img/default-property.webp');
                    @endphp

                    <!-- Main Featured Image Showcase -->
                    <div class="project-two-item mb-3">
                        <div class="img position-relative overflow-hidden rounded-20 shadow-sm" style="height: 460px;">
                            <img id="mainPropertyImage" src="{{ $mainImage }}" alt="{{ $property->title }}"
                                class="img-fluid w-100 h-100 object-fit-cover">

                            <!-- Listing Type Badge -->
                            <div class="position-absolute top-0 start-0 m-4" style="z-index: 5;">
                                <span class="badge bg-dark text-uppercase px-3 py-2 rounded-pill fw-semibold shadow-sm">
                                    For {{ $property->type }}
                                </span>
                            </div>

                            <!-- Fullscreen Lightbox Trigger -->
                            <div class="position-absolute top-0 end-0 m-4" style="z-index: 5;">
                                <a id="mainImagePopupLink" href="{{ $mainImage }}"
                                    class="btn btn-light rounded-circle shadow popup-image d-inline-flex align-items-center justify-content-center"
                                    style="width: 44px; height: 44px;" title="View Full Image">
                                    <i class="fas fa-expand text-dark"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Interactive Thumbnails Strip -->
                    @if ($property->images->count() > 1)
                        <div class="row g-3 mb-5">
                            @foreach ($property->images as $index => $img)
                                @php $thumbUrl = asset('uploads/properties/' . $img->image); @endphp
                                <div class="col-md-3 col-4">
                                    <div class="rounded-20 overflow-hidden shadow-sm property-thumb-box border {{ $index === 0 ? 'border-primary border-2' : '' }}"
                                        style="height: 95px; cursor: pointer;" data-src="{{ $thumbUrl }}">
                                        <img src="{{ $thumbUrl }}" alt="{{ $property->title }}"
                                            class="w-100 h-100 object-fit-cover">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Property Specifications Bar -->
                    <div class="gray-bg rounded-20 p-4 p-md-5 mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="heading-four mb-0">Property Specifications</h3>
                            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">
                                ID: #PROP-{{ $property->id }}
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-3 col-6">
                                <div class="bg-white rounded-20 p-3 text-center h-100 shadow-sm">
                                    <div class="icon-box primary-bg text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                        style="width: 46px; height: 46px;">
                                        <i class="fas fa-bed"></i>
                                    </div>
                                    <span class="text-muted small d-block">Bedrooms</span>
                                    <h5 class="heading-five mb-0 fw-bold">{{ $property->bedrooms ?? 0 }}</h5>
                                </div>
                            </div>

                            <div class="col-sm-3 col-6">
                                <div class="bg-white rounded-20 p-3 text-center h-100 shadow-sm">
                                    <div class="icon-box primary-bg text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                        style="width: 46px; height: 46px;">
                                        <i class="fas fa-bath"></i>
                                    </div>
                                    <span class="text-muted small d-block">Bathrooms</span>
                                    <h5 class="heading-five mb-0 fw-bold">{{ $property->bathrooms ?? 0 }}</h5>
                                </div>
                            </div>

                            <div class="col-sm-3 col-6">
                                <div class="bg-white rounded-20 p-3 text-center h-100 shadow-sm">
                                    <div class="icon-box primary-bg text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                        style="width: 46px; height: 46px;">
                                        <i class="fas fa-vector-square"></i>
                                    </div>
                                    <span class="text-muted small d-block">Area Size</span>
                                    <h5 class="heading-five mb-0 fw-bold">{{ $property->area ?? 'N/A' }}</h5>
                                </div>
                            </div>

                            <div class="col-sm-3 col-6">
                                <div class="bg-white rounded-20 p-3 text-center h-100 shadow-sm">
                                    <div class="icon-box primary-bg text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                        style="width: 46px; height: 46px;">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <span class="text-muted small d-block">Category</span>
                                    <h5 class="heading-five mb-0 fw-bold">{{ $property->category->name ?? 'General' }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Property Description -->
                    <div class="about-content">
                        <h3 class="heading-four mb-3">About This Property</h3>
                        <div class="text text-muted" style="line-height: 1.85;">
                            {!! nl2br(e($property->description)) !!}
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sticky Inquiry & Summary Sidebar -->
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 110px;">
                        <div class="gray-bg rounded-20 p-4 p-md-5 mb-4">
                            <span class="sub-title primary text-uppercase small fw-bold d-block mb-2">
                                Direct Consultation
                            </span>
                            <h3 class="heading-four mb-3">Schedule a Visit or Inquire</h3>
                            <p class="text-muted small mb-4">
                                Have questions about this property or want to arrange an on-site visit? Message us directly
                                on WhatsApp for an immediate response.
                            </p>

                            @php
                                $whatsappNumber = '923055965194';
                                $message =
                                    "Hello, I am interested in your property: {$property->title} (ID: {$property->id}) - Price: PKR " .
                                    number_format($property->price);
                                $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
                            @endphp

                            <!-- Primary WhatsApp CTA -->
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" data-no-ajax
                                class="btn btn-success btn-lg w-100 rounded-pill shadow-sm d-flex align-items-center justify-content-center gap-2 text-white fw-semibold mb-3 py-3">
                                <i class="fab fa-whatsapp fs-4"></i>
                                <span>Chat on WhatsApp</span>
                            </a>

                            <!-- Back to Listings Button (AJAX Powered) -->
                            <a href="{{ url('/') }}"
                                class="theme-btn border-btn w-100 d-inline-flex align-items-center gap-2 justify-content-center rounded-pill hover-effect-btn">
                                <span>Browse More Properties</span>
                                <span class="theme-btn-icon">
                                    <svg class="su-arrow-svg-top-right" width="10" height="10"
                                        viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10 1V8C10 8.29167 9.90625 8.53125 9.71875 8.71875C9.53125 8.90625 9.29167 9 9 9C8.70833 9 8.46875 8.90625 8.28125 8.71875C8.09375 8.53125 8 8.29167 8 8V3.40625L1.71875 9.71875C1.51042 9.90625 1.27083 10 1 10C0.729167 10 0.489583 9.90625 0.28125 9.71875C0.09375 9.51042 0 9.27083 0 9C0 8.72917 0.09375 8.48958 0.28125 8.28125L6.59375 2H2C1.70833 2 1.46875 1.90625 1.28125 1.71875C1.09375 1.53125 1 1.29167 1 1C1 0.708333 1.09375 0.46875 1.28125 0.28125C1.46875 0.09375 1.70833 0 2 0H9C9.29167 0 9.53125 0.09375 9.71875 0.28125C9.90625 0.46875 10 0.708333 10 1Z"
                                            fill="currentColor"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>

                        <!-- Quick Summary Card -->
                        <div class="bg-white border rounded-20 p-4 shadow-sm">
                            <h4 class="heading-five mb-3">Quick Summary</h4>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Property ID</span>
                                    <span class="fw-semibold text-dark">#{{ $property->id }}</span>
                                </li>
                                <li class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Purpose</span>
                                    <span class="badge bg-dark text-uppercase">{{ $property->type }}</span>
                                </li>
                                <li class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Category</span>
                                    <span
                                        class="fw-semibold text-dark">{{ $property->category->name ?? 'General' }}</span>
                                </li>
                                <li class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Location</span>
                                    <span class="fw-semibold text-dark text-end">{{ $property->location }}</span>
                                </li>
                                <li class="d-flex justify-content-between pt-2">
                                    <span>Price</span>
                                    <span class="fw-bold text-primary">PKR {{ number_format($property->price) }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Related Properties Section (Same Native Project Card Style) -->
    @if (isset($relatedProperties) && $relatedProperties->count() > 0)
        <section class="ep-project-two-section gray-bg pt-90 pb-90 border-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="section-title text-center">
                            <span class="sub-title primary text-uppercase position-relative d-inline-block pb-3">
                                Similar Listings
                            </span>
                            <h2 class="heading-two split-text right">Related Properties</h2>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach ($relatedProperties as $relProperty)
                        @php
                            $relFirstImage = $relProperty->images->first()?->image;
                            $relImagePath = $relFirstImage
                                ? asset('uploads/properties/' . $relFirstImage)
                                : asset('home/assets/img/default-property.webp');
                            $relDetailUrl = route('property.show', $relProperty->id);
                        @endphp

                        <div class="col-lg-4 col-md-6">
                            <div class="project-two-item">
                                <div class="img position-relative overflow-hidden">
                                    <a href="{{ $relDetailUrl }}" class="d-block w-100">
                                        <img src="{{ $relImagePath }}" alt="{{ $relProperty->title }}"
                                            class="img-fluid w-100">
                                        <div
                                            class="overlay position-absolute top-50 start-50 w-100 h-100 d-flex align-items-center justify-content-center">
                                            <span
                                                class="arrow-icon secondary-bg d-flex align-items-center flex-shrink-0 justify-content-center rounded-pill">
                                                <span class="btn-icon">
                                                    <svg width="42" height="42" viewBox="0 0 57 56"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M46.336 13.217V30.1876C46.4023 31.8449 45.0101 33.237 43.3529 33.1707C41.6956 33.237 40.3035 31.8449 40.3698 30.1876L40.3035 20.4428L15.7757 44.9706C14.5825 46.1638 12.7263 46.1638 11.5331 44.9706C10.2735 43.711 10.3398 41.9212 11.5331 40.7279L36.0608 16.2002H26.3823C24.725 16.2664 23.3329 14.8743 23.3992 13.217C23.3329 11.5598 24.725 10.1677 26.3823 10.2339H43.3529C45.0101 10.1677 46.4023 11.5598 46.336 13.217Z"
                                                            fill="currentColor"></path>
                                                    </svg>
                                                </span>
                                            </span>
                                        </div>
                                    </a>

                                    <div class="position-absolute top-0 start-0 m-3" style="z-index: 5;">
                                        <span
                                            class="badge bg-dark text-uppercase px-3 py-2 rounded-pill fw-semibold shadow-sm">
                                            {{ $relProperty->type }}
                                        </span>
                                    </div>

                                    <div class="position-absolute bottom-0 start-0 m-3" style="z-index: 5;">
                                        <span class="badge bg-primary text-white px-3 py-2 shadow-sm rounded-3 fw-bold">
                                            PKR {{ number_format($relProperty->price) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text pt-3">
                                    <div class="text-muted small mb-1">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                        {{ Str::limit($relProperty->location, 35) }}
                                    </div>
                                    <h3 class="heading-five title">
                                        <a href="{{ $relDetailUrl }}" class="text-decoration-none">
                                            {{ $relProperty->title }}
                                        </a>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        (function() {
            if (window.__propertyThumbBound) return;
            window.__propertyThumbBound = true;

            document.addEventListener('click', function(e) {
                const thumb = e.target.closest('.property-thumb-box');
                if (!thumb) return;

                const newSrc = thumb.getAttribute('data-src');
                if (!newSrc) return;

                const mainImg = document.getElementById('mainPropertyImage');
                const popupLink = document.getElementById('mainImagePopupLink');

                if (mainImg) {
                    mainImg.style.opacity = '0.65';
                    mainImg.src = newSrc;
                    mainImg.onload = function() {
                        mainImg.style.opacity = '1';
                    };
                }

                if (popupLink) {
                    popupLink.href = newSrc;
                }

                document.querySelectorAll('.property-thumb-box').forEach(function(el) {
                    el.classList.remove('border-primary', 'border-2');
                });
                thumb.classList.add('border-primary', 'border-2');
            });
        })();
    </script>
@endpush
