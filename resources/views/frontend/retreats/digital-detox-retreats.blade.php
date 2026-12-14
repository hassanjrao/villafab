@extends('layouts.frontend')

@section('title', 'Digital Detox Retreats in Temecula Wine Country — Villa Fabulosa')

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
                <h1 class="mb-0">Digital Detox Retreats</h1>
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
        <h2>Unplug in nature, together</h2>
        <p>A digital detox works best when there is something better to do than check a phone. Villa Fabulosa is a private 5-acre hillside estate in Temecula Wine Country, surrounded by vineyards and open hills, with enough to do outdoors to keep a group of up to 24 busy and off their screens all weekend.</p>

        <h2>Outdoors, on the property</h2>
        <ul>
            <li>A <a href="{{ route('the-pool') }}">private pool</a> with two Baja shelves and an 8' × 12' spa.</li>
            <li>An <a href="{{ route('miniature-golf-course') }}">18-hole miniature golf course</a> with 360-degree views of wine country.</li>
            <li>A <a href="{{ route('the-sports-area') }}">sports court</a> for pickleball, basketball, volleyball and badminton, plus bocce, cornhole and a putting green.</li>
            <li>A pergola seating 20 beside the outdoor kitchen, for long meals and sunsets.</li>
        </ul>

        <h2>Nature nearby</h2>
        <p>Lake Skinner is about three minutes from the villa, with fishing, camping and hiking for a morning away from the house. Hot air balloons rise over the valley on many mornings, and the estate's hillside setting gives panoramic views of them. More than 55 wineries are within a few miles for an afternoon of tastings. See the <a href="{{ route('temecula') }}">Temecula guide</a>.</p>

        <h2>Indoors, without screens</h2>
        <p>The second sitting area has board games, the <a href="{{ route('game-rooms') }}">game room</a> has air hockey, foosball, shuffleboard, a poker table and a pool table, and cooking for the group in the kitchen is an activity in itself. The bedrooms have TVs, but nothing says they have to be switched on.</p>

        <h2>Making the detox stick</h2>
        <p>Agree the rules before you arrive: a basket for phones at the door, set times to check messages, and a plan for each day so nobody reaches for a screen out of boredom. A morning at the lake, an afternoon on the court and dinner under the pergola leaves little time to miss them.</p>

        <h2>Questions</h2>
        <dl class="retreat_faq">
            @include('frontend.retreats.partials.faq-common')
        </dl>
        <p class="mt-4"><a href="{{ route('book-now') }}" class="btn btn-primary">Check dates and book direct</a></p>
        <p class="mt-3">Also see <a href="{{ route('spiritual-retreats') }}">spiritual retreats</a> and <a href="{{ route('fitness-retreats') }}">fitness retreats</a>.</p>
    </div>
</section>

@endsection