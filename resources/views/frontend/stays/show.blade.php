@extends('layouts.frontend')

@section('title', $page['title'])
@section('description', $page['description'])
@section('og_image', $page['amenities'][0]['image'])

@section('head_extra')
<style>
    .stay_breadcrumb { font-size: .9rem; }
    .stay_breadcrumb a { color: inherit; text-decoration: underline; }
    .stay_lead { font-size: 1.15rem; line-height: 1.7; max-width: 52rem; margin: 0 auto; }
    .stay_section { max-width: 52rem; margin: 0 auto; }
    .stay_card img { width: 100%; height: 220px; object-fit: cover; }
    .stay_card .card-body { text-align: left; }
    .stay_faq dt { font-weight: 700; margin-top: 1.25rem; }
    .stay_faq dd { margin-left: 0; }
    .stay_links a { display: inline-block; margin: .25rem .5rem; }
    .stay_photo { width: 100%; aspect-ratio: 3 / 2; object-fit: cover; }
</style>
@endsection

@section('content')

<div class="site_subheader">
    <div class="container">
        <div class="col-lg-12">
            <h1 class="mb-0">{{ $page['h1'] }}</h1>
        </div>
    </div>
</div>

<section class="site_section_wrapper py-5" style="height:auto">
    <div class="container">
        <nav aria-label="Breadcrumb" class="stay_breadcrumb text-center mb-4">
            <a href="{{ route('home') }}">Home</a> ›
            <a href="{{ route('stays') }}">Stays</a> ›
            <span aria-current="page">{{ $page['h1'] }}</span>
        </nav>

        <p class="stay_lead text-center mb-4">{{ $page['intro'] }}</p>

        <ul class="site_villa_info list-inline text-center mb-4">
            <li class="list-inline-item"><i class="fa fa-users" aria-hidden="true"></i> Up to 24 guests</li>
            <li class="list-inline-item"><i class="fa fa-home" aria-hidden="true"></i> 7 bedrooms</li>
            <li class="list-inline-item"><i class="fa fa-bed" aria-hidden="true"></i> 12 beds</li>
            <li class="list-inline-item"><i class="fa fa-bath" aria-hidden="true"></i> 5.5 baths</li>
        </ul>

        <p class="text-center">
            <a href="{{ route('book-now') }}" class="btn btn-primary btn-lg">Check dates &amp; book direct</a>
        </p>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container stay_section">
        <h2 class="mb-3">{{ $page['keyword_block']['heading'] }}</h2>
        @foreach ($page['keyword_block']['body'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
        <h3 class="h5 mt-4">{{ $page['plan']['heading'] }}</h3>
        <p>{{ $page['plan']['body'] }}</p>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container">
        <h2 class="text-center mb-4">Highlights of the estate</h2>
        <div class="row">
            @foreach ($page['amenities'] as $amenity)
                <div class="col-md-4 mb-4">
                    <div class="card stay_card h-100">
                        <img src="{{ asset($amenity['image']) }}" alt="{{ $amenity['alt'] }}" width="400" height="220" loading="lazy" decoding="async">
                        <div class="card-body">
                            <h3 class="h5">{{ $amenity['title'] }}</h3>
                            <p class="mb-2">{{ $amenity['text'] }}</p>
                            <a href="{{ route($amenity['route']) }}">See {{ strtolower($amenity['title']) }}</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container stay_section">
        <h2 class="mb-3">Where everyone sleeps</h2>
        <p>The seven bedrooms are named after wines and split across two floors, with twelve beds between them, so groups of up to 24 can plan rooms by family or friend group before arriving.</p>
        <ul>
            <li><strong>Upstairs:</strong> Cabernet (king bed), Merlot (queen bed), and Pinot Noir and Zinfandel (two queen beds each).</li>
            <li><strong>Downstairs:</strong> Champagne (two queen beds), Chardonnay (queen bed) and the Bridal Suite (queen bed).</li>
            <li><strong>Game room:</strong> two queen sofa beds for extra sleepers.</li>
        </ul>
        <p>Every bedroom has a wall-mounted 4K smart TV with Netflix and commercial-free Hulu. Downstairs, the grand room has 20-foot ceilings and sofas for nine, and the handcrafted dining table seats 16, with four more at the kitchen island. See the <a href="{{ route('floorplan') }}">floor plan</a> and <a href="{{ route('the-rooms') }}">the rooms</a>.</p>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container">
        <h2 class="text-center mb-4">Photos of the estate</h2>
        <div class="row">
            @foreach ($page['gallery'] as $photo)
                <div class="col-6 col-md-3 mb-3">
                    <img src="{{ asset($photo['src']) }}" alt="{{ $photo['alt'] }}" class="img-fluid rounded stay_photo" width="600" height="400" loading="lazy" decoding="async">
                </div>
            @endforeach
        </div>
        <p class="text-center"><a href="{{ route('gallery') }}">See the full photo gallery</a></p>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container stay_section">
        <h2 class="mb-3">{{ $page['location_block']['heading'] }}</h2>
        @foreach ($page['location_block']['body'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
        <h3 class="h5 mt-4">Getting here</h3>
        <p>{{ $page['location_block']['getting_here'] }} <a href="{{ route('maps') }}">Maps and directions</a>.</p>

        <h3 class="h5 mt-4">{{ $page['nearby']['heading'] }}</h3>
        <p>{{ $page['nearby']['lead'] }} {{ $page['nearby']['closest'] }} See all of them on our <a href="{{ route('wineries') }}">nearby wineries</a> page.</p>
        <p>{{ $page['nearby']['extra'] }}</p>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container stay_section">
        <h2 class="mb-2">Frequently asked questions</h2>
        <dl class="stay_faq">
            @foreach ($page['faqs'] as $faq)
                <dt>{{ $faq['q'] }}</dt>
                <dd>{{ $faq['a'] }}</dd>
            @endforeach
            @if ($minimumStay)
                <dt>Is there a minimum stay?</dt>
                <dd>Yes: {{ $minimumStay }}. The booking calendar applies the right minimum when you choose your dates.</dd>
            @endif
        </dl>
        <p class="mt-3">More answers about minimum stays, payment and events are on our <a href="{{ route('faq') }}">FAQ page</a>.</p>
        <p class="mt-4"><a href="{{ route('book-now') }}" class="btn btn-outline-primary">See availability and prices</a></p>
    </div>
</section>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container text-center stay_links">
        <h2 class="h4 mb-3">Also see</h2>
        <p class="mb-2">
            @foreach ($related['same_keyword'] as $rel)
                <a href="{{ url($rel['path']) }}">{{ $rel['h1'] }}</a>
            @endforeach
        </p>
        <p class="mb-2">
            @foreach ($related['same_location'] as $rel)
                <a href="{{ url($rel['path']) }}">{{ $rel['h1'] }}</a>
            @endforeach
        </p>
        <p><a href="{{ route('stays') }}">All stays at Villa Fabulosa</a></p>
    </div>
</section>

@endsection
