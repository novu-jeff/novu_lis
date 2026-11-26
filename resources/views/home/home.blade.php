@extends('layouts.app')

@section('content')

{{-- Hero Carousel --}}
<section class="lis-hero-section">
    <div class="hero-carousel-wrapper">
        <div class="hero-carousel"
            id="heroCarousel"
            data-gallery-url="{{ rtrim(config('services.cms.api_url'), '/') }}/gal-photos">

            <div class="hero-loading">
                <i class="fas fa-spinner fa-spin"></i>
                Loading photos...
            </div>

        </div>
    </div>
</section>

{{-- Quick Access --}}
<section class="container py-5">
    <div class="text-center mb-5">
        <span class="lis-section-label">EXPLORE THE PORTAL</span>
        <h2 class="lis-section-title">Legislative Information System</h2>
        <p class="text-muted mb-0">Quick access to legislative information and public records</p>
    </div>

    <div class="row g-4" id="cta-container">

        {{-- Members --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h5>Members</h5>
                    <p>View all members of the council.</p>
                    <a href="{{ route('members.index') }}" class="btn btn-primary">
                        View Members <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Standing Committee --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h5>Standing Committees</h5>
                    <p>Explore the council's standing committees.</p>
                    <a href="{{ route('standing-committee.index') }}" class="btn btn-primary">
                        Explore <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- District Assignments --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <h5>District Assignments</h5>
                    <p>Browse council members by district assignment.</p>
                    <a href="{{ route('district-assignments.index') }}" class="btn btn-primary">
                        Browse <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Committee Reports --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <h5>Committee Reports</h5>
                    <p>Read reports prepared by legislative committees.</p>
                    <a href="{{ route('committee-reports.index') }}" class="btn btn-primary">
                        Read Reports <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Resolutions --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <h5>Resolutions</h5>
                    <p>Access approved and published resolutions.</p>
                    <a href="{{ route('resolution.index') }}" class="btn btn-primary">
                        View Resolutions <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Ordinances --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <h5>Ordinances</h5>
                    <p>Access municipal ordinances and legislation.</p>
                    <a href="{{ route('ordinance.index') }}" class="btn btn-primary">
                        View Ordinances <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Session Meetings --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h5>Session Meetings</h5>
                    <p>View legislative sessions and meeting information.</p>
                    <a href="{{ route('session-meeting.index') }}" class="btn btn-primary">
                        View Meetings <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Executive Orders --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <h5>Executive Orders</h5>
                    <p>Browse published executive orders.</p>
                    <a href="{{ route('executive-order.index') }}" class="btn btn-primary">
                        Browse Orders <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Photo Journal --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-camera-retro"></i>
                    </div>
                    <h5>Photo Journal</h5>
                    <p>Explore photo journals and highlights from council activities.</p>
                    <a href="{{ route('photo-journals.index') }}" class="btn btn-primary">
                        View Photos <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Organizational Chart --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-sitemap"></i>
                    </div>
                    <h5>Organizational Chart</h5>
                    <p>View the organizational structure of the council.</p>
                    <a href="{{ route('organization.index') }}" class="btn btn-primary">
                        View Chart <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Calendar Events --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <h5>Calendar of Events</h5>
                    <p>Check upcoming events and scheduled activities.</p>
                    <a href="{{ route('calendar-event.index') }}" class="btn btn-primary">
                        View Calendar <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Barangay Officials --}}
        <div class="col-12 col-sm-6 col-lg-4 cta-item">
            <div class="card lis-feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="fa-solid fa-building-user"></i>
                    </div>
                    <h5>Barangay Officials</h5>
                    <p>Find information about barangay officials.</p>
                    <a href="{{ route('barangay-officials.index') }}" class="btn btn-primary">
                        View Officials <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="photo-lightbox"
     id="photoLightbox"
     role="dialog"
     aria-modal="true"
     aria-label="Photo viewer">

    <div class="lightbox-content">
        <button type="button"
                class="lightbox-close"
                id="lightboxClose"
                aria-label="Close photo viewer">
            &times;
        </button>

        <button type="button"
                class="lightbox-prev"
                id="lightboxPrev"
                aria-label="Previous photo">
            <i class="fas fa-chevron-left"></i>
        </button>

        <img src=""
             alt=""
             class="lightbox-image"
             id="lightboxImage">

        <div class="lightbox-caption" id="lightboxCaption"></div>

        <button type="button"
                class="lightbox-next"
                id="lightboxNext"
                aria-label="Next photo">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>

<style>
    .lis-hero-section {
        background: #f4f7fb;
        overflow: hidden;
    }

    .hero-carousel-wrapper {
        width: 100%;
        overflow: hidden;
        padding: 20px 0;
    }

    .hero-carousel {
        min-height: 240px;
        visibility: hidden;
    }

    .hero-carousel.slick-initialized {
        visibility: visible;
    }

    .hero-carousel .hero-slide {
        position: relative;
        height: 260px;
        margin: 0 8px;
        overflow: hidden;
        border-radius: 14px;
        background: #e9eef5;
    }

    .hero-carousel .hero-slide img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .45s ease;
    }

    .hero-carousel .hero-slide:hover img {
        transform: scale(1.04);
    }

    .hero-carousel .slick-list {
        padding: 4px 0 12px;
    }

    .hero-carousel .slick-track {
        display: flex;
    }

    .hero-carousel .slick-slide {
        height: auto;
    }

    .hero-carousel .slick-slide > div {
        height: 100%;
    }

    

    .hero-loading,
    .hero-empty {
        min-height: 240px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 30px;
        text-align: center;
    }

    .lis-section-label {
        display: inline-block;
        margin-bottom: 10px;
        color: #0d6efd;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .lis-section-title {
        color: #172b4d;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: -.5px;
    }

    .lis-feature-card {
        border: 1px solid #edf0f5;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(20, 40, 80, .045);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .lis-feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(20, 40, 80, .10);
    }

    .lis-feature-card .card-body {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 28px;
    }

    .feature-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        border-radius: 14px;
        background: #eaf2ff;
        color: #0d6efd;
        font-size: 1.35rem;
    }

    .lis-feature-card h5 {
        color: #172b4d;
        font-weight: 700;
    }

    .lis-feature-card p {
        flex-grow: 1;
        color: #6c757d;
        line-height: 1.65;
    }

    .lis-feature-card .btn {
        border-radius: 9px;
        padding: 9px 16px;
        font-weight: 600;
    }

    @media (max-width: 767.98px) {
        .hero-carousel .hero-slide {
            height: 210px;
            margin: 0 5px;
        }

        .hero-carousel-wrapper {
            padding: 12px 0;
        }

        .lis-section-title {
            font-size: 1.45rem;
        }

        .lis-feature-card .card-body {
            padding: 22px;
        }
    }

    .hero-carousel {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
}

.hero-slide {
    position: relative;
    height: 420px;
    overflow: hidden;
    cursor: zoom-in;
    background: #f1f5f9;
}

.hero-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.hero-slide:hover img {
    transform: scale(1.04);
}

.hero-slide-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: flex-end;
    padding: 28px;
    color: #fff;
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.75),
        rgba(0, 0, 0, 0.05) 65%
    );
    pointer-events: none;
}

.hero-slide-title {
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
}

.hero-loading,
.hero-empty {
    min-height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: #64748b;
}

/* Photo popup */
.photo-lightbox {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 30px;
    background: rgba(0, 0, 0, 0.94);
}

.photo-lightbox.is-open {
    display: flex;
}

.lightbox-content {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.lightbox-image {
    display: block;
    max-width: 90%;
    max-height: 82vh;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
}

.lightbox-caption {
    color: #fff;
    margin-top: 16px;
    text-align: center;
    font-size: 1rem;
}

.lightbox-close,
.lightbox-prev,
.lightbox-next {
    position: absolute;
    z-index: 2;
    border: 0;
    color: #fff;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s ease;
}

.lightbox-close:hover,
.lightbox-prev:hover,
.lightbox-next:hover {
    background: rgba(255, 255, 255, 0.3);
}

.lightbox-close {
    top: 12px;
    right: 12px;
    font-size: 24px;
}

.lightbox-prev {
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
}

.lightbox-next {
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
}

@media (max-width: 768px) {
    .hero-slide {
        height: 280px;
    }

    .hero-slide-overlay {
        padding: 18px;
    }

    .hero-slide-title {
        font-size: 1.1rem;
    }

    .photo-lightbox {
        padding: 12px;
    }

    .lightbox-image {
        max-width: 100%;
        max-height: 75vh;
    }

    .lightbox-prev {
        left: 4px;
    }

    .lightbox-next {
        right: 4px;
    }
}
</style>

@endsection

@push('scripts')
<script>
$(function () {
    const $carousel = $('#heroCarousel');
    const galleryUrl = $carousel.data('gallery-url');

    function showMessage(title, message) {
        $carousel.html(
            $('<div>', {
                class: 'hero-empty w-100'
            }).append(
                $('<i>', {
                    class: 'fa-regular fa-images fa-2x text-muted mb-3'
                }),
                $('<h5>', {
                    class: 'mb-2',
                    text: title
                }),
                $('<p>', {
                    class: 'text-muted mb-0',
                    text: message
                })
            )
        );
    }

    function resolveImageUrl(photo) {
        // Adapt these fields to the actual CMS API response.
        const value =
            photo.image_url ||
            photo.url ||
            photo.image ||
            photo.path ||
            photo.file_path;

        if (!value || typeof value !== 'string') {
            return null;
        }

        // Keep absolute HTTP(S) URLs as returned by the CMS.
        if (/^https?:\/\//i.test(value)) {
            return value;
        }

        // Relative CMS storage paths use the existing LIS storage proxy.
        const path = value
            .replace(/^\/+/, '')
            .replace(/^storage\//, '');

        return '{{ url('/storage') }}/' + path
            .split('/')
            .map(encodeURIComponent)
            .join('/');
    }

    function renderPhotos(photos) {
        if (!Array.isArray(photos) || photos.length === 0) {
            showMessage(
                'No gallery photos yet',
                'Published photos from the CMS Photo Gallery will appear here.'
            );
            return;
        }

        $carousel.empty();

        photos.forEach(function (photo) {
            const imageUrl = resolveImageUrl(photo);

            if (!imageUrl) {
                return;
            }

            const $image = $('<img>', {
                src: imageUrl,
                alt: photo.title || photo.caption || 'Legislative photo',
                loading: 'lazy'
            });

            $image.on('error', function () {
                $(this).closest('.hero-slide').remove();

                if (
                    $carousel.hasClass('slick-initialized') &&
                    $carousel.find('.hero-slide').length === 0
                ) {
                    $carousel.slick('unslick');
                    showMessage(
                        'Photos unavailable',
                        'The gallery photos could not be loaded.'
                    );
                }
            });

            const $slide = $('<div>', {
                class: 'hero-slide'
            }).append($image);

            $carousel.append($slide);
        });

        if ($carousel.find('.hero-slide').length === 0) {
            showMessage(
                'No displayable photos',
                'Check the image URLs returned by the CMS.'
            );
            return;
        }

        if (typeof $.fn.slick !== 'function') {
            showMessage(
                'Carousel unavailable',
                'The Slick Carousel JavaScript library is not loaded.'
            );
            return;
        }

        $carousel.slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3500,
            speed: 600,
            arrows: true,
            dots: false,
            infinite: $carousel.find('.hero-slide').length > 4,
            adaptiveHeight: false,
            pauseOnHover: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }

    if (!galleryUrl) {
        showMessage(
            'Gallery not configured',
            'The CMS gallery endpoint is not configured.'
        );
        return;
    }

    $.ajax({
        url: galleryUrl,
        method: 'GET',
        dataType: 'json',
        headers: {
            'Accept': 'application/json'
        },
        success: function (response) {
            // Supports common Laravel API response formats.
            let photos = Array.isArray(response)
                ? response
                : (response.data || response.photos || []);

            // Support Laravel paginated responses.
            if (!Array.isArray(photos) && Array.isArray(photos.data)) {
                photos = photos.data;
            }

            // Display only photos explicitly marked as visible when
            // the API supplies a visibility field.
            photos = photos.filter(function (photo) {
                const visibility =
                    photo.is_active ??
                    photo.is_visible ??
                    photo.status;

                if (visibility === undefined || visibility === null) {
                    return true;
                }

                return visibility === true ||
                    visibility === 1 ||
                    visibility === '1' ||
                    visibility === 'active' ||
                    visibility === 'published';
            });

            renderPhotos(photos);
        },
        error: function (xhr) {
            console.error(
                'CMS Photo Gallery request failed:',
                xhr.status,
                xhr.responseText
            );

            showMessage(
                'Unable to load gallery',
                'Please check the CMS API URL, API response, and cross-origin access settings.'
            );
        }
    });
});
</script>
@endpush
