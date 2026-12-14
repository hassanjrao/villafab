@extends('layouts.frontend')

@section('title', 'Fitness Retreats in Temecula Wine Country — Villa Fabulosa')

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
                <h1 class="mb-0">Fitness Retreats</h1>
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
        <h2>An active group stay in Temecula Wine Country</h2>
        <p>Villa Fabulosa is a private 5-acre estate on a hillside in Temecula Wine Country, with room for 24 guests to stay on site. For a fitness or wellness weekend, the draw is that almost everything happens without leaving the property: training outdoors in the morning, healthy meals cooked in your own kitchen, and the pool and spa to recover.</p>

        <h2>Move on the property</h2>
        <ul>
            <li><strong><a href="{{ route('the-sports-area') }}">The sports court</a>:</strong> pickleball and basketball, plus volleyball and badminton, with balls and equipment for soccer, football and more.</li>
            <li><strong>Lawn games:</strong> bocce, cornhole and a putting green.</li>
            <li><strong><a href="{{ route('miniature-golf-course') }}">18-hole miniature golf</a>:</strong> a challenging course with 360-degree views, good for a lighter afternoon.</li>
            <li><strong><a href="{{ route('the-pool') }}">The pool and spa</a>:</strong> a private pool with two Baja shelves and an 8' × 12' spa for recovery.</li>
        </ul>
        <p>The facilities are outdoors, so bring mats, bands or weights if your programme needs them. The grand room and backyard give plenty of space for group sessions.</p>

        <h2>Off the property</h2>
        <p>Lake Skinner is about three minutes from the villa, with trails for hiking and walks by the water. Temecula's golf courses are a short drive away.</p>

        <h2>Eating well as a group</h2>
        <p>A fitness or weight-loss retreat lives or dies on the food. The indoor kitchen has a double oven, two dishwashers, an ice maker and place settings for 20, and the outdoor kitchen has a BBQ, a teppanyaki grill and two pizza ovens beside a pergola that seats 20. Plan and cook your own menu, or bring in an approved caterer. The <a href="{{ route('kitchen') }}">kitchen page</a> shows what is usually stocked.</p>

        <h2>A sample day</h2>
        <p>Start with a walk or run at Lake Skinner, then breakfast together at the 16-seat dining table. Late morning on the sports court, lunch from the grill, and an afternoon of mini golf, bocce or a session in the pool. Finish in the spa as the sun sets over the vineyards.</p>

        <h2>Questions</h2>
        <dl class="retreat_faq">
            @include('frontend.retreats.partials.faq-common')
        </dl>
        <p class="mt-4"><a href="{{ route('book-now') }}" class="btn btn-primary">Check dates and book direct</a></p>
        <p class="mt-3">Planning for a company? See <a href="{{ route('corporate-retreats') }}">corporate retreats</a>.</p>
    </div>
</section>

@endsection