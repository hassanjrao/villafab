@extends('layouts.frontend')

@section('title', 'Spiritual Retreats in Temecula Wine Country — Villa Fabulosa')

@section('head_extra')
<style>
    @media screen and (max-width: 767px) {
        .site_header_carousel_fixed .carousel-item { height: calc(40vh - 80px); }
    }
</style>
@include('frontend.retreats.partials.style')
@endsection

@section('content')

<div class="container-fluid">
    <!-- Sub Header -->
    <div class="site_subheader">
        <div class="container-fluid"><div class="col-lg-12">
            <div class="site_subheader_inner">
                <h1 class="mb-0">Spiritual Retreats</h1>
            </div>
        </div></div>
    </div>

    <!-- Slider -->
    <div id="site_gallery_carousel" class="site_header_carousel_fixed carousel slide" data-interval="false">
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image:url({{ asset('frontend/imgs/villa-fabulosa-corporate-retreats-01.webp') }});"></div>
        </div>
    </div>

    <!-- Villa Info -->
    <div id="villinfo" class="site_villa_info_wrapper mt-2 mb-2">
        <div class="container">
            <div class="row mb-3">
                <div class="col-lg-12 text-center">
                    <h2 class="site_title_letter_space site_villa_name mb-3">Villa Fabulosa</h2>
                    <h3 class="site_title_letter_space">An enchanting haven of indulgence with unparalleled beauty, luxury, and elegance.</h3>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-lg-12">
                    <ul class="site_villa_info list-inline">
                        <li class="list-inline-item"><i class="fa fa-users"></i> 24 Guests</li>
                        <li class="list-inline-item"><i class="fa fa-home"></i> 7 Bedrooms</li>
                        <li class="list-inline-item"><i class="fa fa-bed"></i> 12 Beds</li>
                        <li class="list-inline-item"><i class="fa fa-bath"></i> 5.5 Baths</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row text-center">
                <div class="col-lg-12">
                    <p class="lead">Perched on a breathtaking hillside, this architectural masterpiece boasts panoramic views of hot air balloons and Temecula wine country, where over 55 nearby wineries await your exploration.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Video -->
    <div class="container">
        <div class="site_video_wrapper mb-5">
            <div class="row">
                <div class="col-lg-12">
                    @include('layouts.partials.video-facade', ['videoId' => 'u5zfhEQfkpk', 'title' => 'Tour Villa Fabulosa in Temecula Wine Country'])
                </div>
            </div>
        </div>
    </div>
</div>

<section class="site_section_wrapper pb-5" style="height:auto">
    <div class="container retreat_section">
        <h2>A quiet hillside for spiritual, yoga and meditation retreats</h2>
        <p>Villa Fabulosa sits on a hillside above Temecula Wine Country, with 360-degree views over vineyards and rolling hills. Your group rents the whole 5-acre estate, so there are no other guests and no shared spaces: up to 24 people can stay, practise and eat together in one place.</p>

        <h2>Space to practise</h2>
        <ul>
            <li><strong>The grand room:</strong> 20-foot ceilings, large windows and a 15-foot sliding door that opens the room to the backyard, for indoor sessions with plenty of light.</li>
            <li><strong>The backyard:</strong> open outdoor space for yoga, meditation or a group circle, with views across the valley.</li>
            <li><strong>The pergola:</strong> shaded seating for 20, a natural place for talks, journaling or a shared meal.</li>
            <li><strong>A second sitting area:</strong> a smaller, quieter room for one-to-one conversations.</li>
        </ul>
        <p>Bring your own mats, cushions and props. See <a href="{{ route('the-rooms') }}">the rooms</a> to plan where each session will happen.</p>

        <h2>Mornings and evenings</h2>
        <p>Hot air balloons drift over the valley on many mornings, and the hillside gives a clear view of them from the estate, which makes for an unusual sunrise meditation. In the evening, the <a href="{{ route('the-pool') }}">8' × 12' spa</a> and the pool area are a calm place to end the day. Lake Skinner, about three minutes away, has trails for walking meditation by the water.</p>

        <h2>Meals together</h2>
        <p>Cooking and eating together is part of many retreats. The kitchen is set up for a large group, with place settings for 20 and a 16-seat dining table plus four seats at the island, and the outdoor kitchen sits beside the pergola. You can also use an approved caterer. See the <a href="{{ route('kitchen') }}">kitchen</a>.</p>

        <h2>Rooms for reflection</h2>
        <p>The seven bedrooms are named after wines and spread across two floors, so participants can have quiet space between sessions. Every bathroom has a rain shower.</p>

        <h2>Questions</h2>
        <dl class="retreat_faq">
            @include('frontend.retreats.partials.faq-common')
        </dl>
        <p class="mt-4"><a href="{{ route('book-now') }}" class="btn btn-primary">Check dates and book direct</a></p>
        <p class="mt-3">Also see <a href="{{ route('digital-detox-retreats') }}">digital detox retreats</a> and <a href="{{ route('spa-retreats') }}">spa retreats</a>.</p>
    </div>
</section>

@endsection