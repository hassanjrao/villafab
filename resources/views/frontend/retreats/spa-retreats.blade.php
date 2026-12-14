@extends('layouts.frontend')

@section('title', 'Spa Retreats in Temecula Wine Country — Villa Fabulosa')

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
                <h1 class="mb-0">Spa Retreats</h1>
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
        <h2>A private spa weekend for your group</h2>
        <p>Villa Fabulosa is a private 5-acre estate on a hillside in Temecula Wine Country, rented as a whole by one group of up to 24 guests. For a spa or wellness retreat, a birthday spa weekend or a pre-wedding getaway, it gives you a pool and spa of your own, room to get ready together, and the valley's wineries a few minutes away.</p>

        <h2>Pool and spa</h2>
        <p>The <a href="{{ route('the-pool') }}">private pool</a> has two Baja shelves for lounging in the shallows, four lounge chairs and an 8' × 12' spa. The pool area is private to your group, with views over the vineyards.</p>

        <h2>Getting ready together</h2>
        <p>The 400-square-foot <a href="{{ route('bridal-suite') }}">bridal suite</a> has four hair and makeup stations, a champagne bar, a full-size mirror and a walk-in closet, so a group can get ready in one room. Every bathroom has a rain shower, and two of the 5.5 bathrooms have dual shower heads.</p>

        <h2>Healthy food and a reset</h2>
        <p>For a detox-style retreat, plan your own menu in the kitchen, which has a double oven, two dishwashers, two coffee machines, an ice maker and place settings for 20, or bring in an approved caterer. The outdoor kitchen and a pergola seating 20 are next to the pool. See the <a href="{{ route('kitchen') }}">kitchen</a>.</p>

        <h2>Around Temecula</h2>
        <p>Temecula has day spas and resort spas a short drive away, and more than 55 wineries are within a few miles of the villa. Lake Skinner, about three minutes away, is good for a gentle morning walk, and hot air balloons drift over the valley on many mornings. See the <a href="{{ route('wineries') }}">nearby wineries</a>.</p>

        <h2>Questions</h2>
        <dl class="retreat_faq">
            @include('frontend.retreats.partials.faq-common')
        </dl>
        <p class="mt-4"><a href="{{ route('book-now') }}" class="btn btn-primary">Check dates and book direct</a></p>
        <p class="mt-3">Also see <a href="{{ route('spiritual-retreats') }}">spiritual retreats</a> and <a href="{{ route('fitness-retreats') }}">fitness retreats</a>.</p>
    </div>
</section>

@endsection