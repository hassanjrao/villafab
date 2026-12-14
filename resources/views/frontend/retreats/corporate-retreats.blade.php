@extends('layouts.frontend')

@section('title', 'Corporate Retreats in Temecula Wine Country — Villa Fabulosa')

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
                <h1 class="mb-0">Corporate Retreats</h1>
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
        <h2>A private estate for company retreats in Temecula Wine Country</h2>
        <p>Villa Fabulosa is a 5-acre hillside estate in the middle of Temecula's Winery Loop, and your company has the whole property to itself. Up to 24 people can stay overnight in 7 bedrooms, so a leadership team, a sales team or a small company can meet, eat and unwind in one place instead of being spread across hotel floors.</p>
        <p>It is a private home rather than a conference hotel. That means no other guests, no shared lobby and no fixed banquet times: your group sets the agenda, and the house, the grounds and the kitchens are yours for the stay.</p>

        <h2>Where the group meets</h2>
        <ul>
            <li><strong>The grand room:</strong> 20-foot ceilings, large windows and a 15-foot sliding door onto the backyard, with three electric sofas seating nine around the fireplace.</li>
            <li><strong>The dining room:</strong> a handcrafted table seating 16, plus four more at the kitchen island, which works for working sessions as well as meals.</li>
            <li><strong>A second sitting area:</strong> a separate space with a TV for breakout groups or a quieter conversation.</li>
            <li><strong>The pergola:</strong> outdoor seating for 20 beside the outdoor kitchen, for sessions in the open air and dinners at sunset.</li>
        </ul>
        <p>There is no dedicated meeting room or conference equipment listed for the house, so tell the host what you need for presentations when you enquire. See <a href="{{ route('the-rooms') }}">the rooms</a> and the <a href="{{ route('floorplan') }}">floor plan</a> to plan the space.</p>

        <h2>Team building on site</h2>
        <p>Groups of 16 to 40 can add a coached <a href="{{ route('team-bonding') }}">team bonding experience</a>: three hours of games run by a coach, with all props and medals for the winners included, at $75 per person. It needs a one-night stay on a weekday or two nights at a weekend, and can also be run at a public park. Call 619-578-4013 to check availability.</p>
        <p>The games are short, loud and easy to join, and most need a team to talk and plan before they move:</p>
        <ul class="retreat_links">
            <li><a href="{{ url('/balloon-race') }}">Balloon Race</a></li>
            <li><a href="{{ url('/butt-balloon') }}">Butt Balloon</a></li>
            <li><a href="{{ url('/legs-tied') }}">Legs Tied</a></li>
            <li><a href="{{ url('/mine-fields') }}">Mine Fields</a></li>
            <li><a href="{{ url('/pass-the-ball') }}">Pass the Ball</a></li>
            <li><a href="{{ url('/pass-the-block') }}">Pass the Block</a></li>
            <li><a href="{{ url('/ping-pong-in-a-cup') }}">Ping Pong in a Cup</a></li>
            <li><a href="{{ url('/rope-escape') }}">Untangle (Rope Escape)</a></li>
            <li><a href="{{ url('/stuck-on-paper') }}">Stuck on Paper</a></li>
            <li><a href="{{ url('/the-nuts-stacker') }}">Nuts Stacker</a></li>
        </ul>

        <h2>Between sessions</h2>
        <p>The estate has a <a href="{{ route('the-pool') }}">private pool</a> with two Baja shelves and an 8' × 12' spa, a <a href="{{ route('the-sports-area') }}">sports court</a> for pickleball, basketball, volleyball and badminton, a putting green and bocce, an <a href="{{ route('miniature-golf-course') }}">18-hole miniature golf course</a> with 360-degree views, and a <a href="{{ route('game-rooms') }}">game room</a> with full-size arcades, air hockey, foosball, shuffleboard, a poker table and a pool table. Friendly competition on the court often does more for a team than another hour in a meeting.</p>

        <h2>Meals for the whole team</h2>
        <p>The indoor kitchen has a double oven, two dishwashers, two coffee machines, an ice maker, a wine cooler and place settings for 20. Outside, the outdoor kitchen has two pizza ovens, a teppanyaki grill, a BBQ and a full refrigerator. Your team can cook together, or you can bring in a caterer, who must be an approved vendor of Villa Fabulosa. The <a href="{{ route('kitchen') }}">kitchen page</a> shows what is usually stocked.</p>

        <h2>Wine country, golf and the lake</h2>
        <p>More than 55 wineries are within a few miles, many with restaurants, so a team dinner or a tasting is a short drive away. Temecula's golf courses and Pechanga Casino are nearby, Lake Skinner is about three minutes from the villa for a morning walk, and hot air balloons rise over the valley on many mornings. See the <a href="{{ route('wineries') }}">nearby wineries</a> and the <a href="{{ route('temecula') }}">Temecula guide</a>.</p>

        <h2>One way to plan a two-day offsite</h2>
        <p><strong>Day one:</strong> arrive in the afternoon, settle into rooms, then a first session around the dining table. Pizza from the outdoor ovens under the pergola, and an evening in the game room or the spa.</p>
        <p><strong>Day two:</strong> an early walk at Lake Skinner or coffee watching the balloons, a morning working session in the grand room, then the coached team bonding games after lunch. Finish with a winery dinner nearby.</p>

        <h2>Getting here</h2>
        <p>The estate is at 39575 Camino Del Vino, Temecula, CA 92592. From San Diego it is about 60 miles north on I-15. Orange County is roughly 50 to 60 miles away, and downtown Los Angeles about 85 to 90 miles, so most Southern California teams can drive in within one to two and a half hours. The house has two Tesla chargers. See <a href="{{ route('maps') }}">maps and directions</a>.</p>

        <h2>Questions planners ask</h2>
        <dl class="retreat_faq">
            <dt>How many people can stay overnight?</dt>
            <dd>Up to 24 guests in 7 bedrooms with 12 beds and 5.5 bathrooms.</dd>
            <dt>Can more people join for a day event?</dt>
            <dd>Yes. Private events are possible when you book at least two nights, and the backyard converts into an event space seating up to 125. An event fee of $750 applies for up to 50 guests and $1,500 for more than 50, including a parking attendant. See <a href="{{ route('events') }}">events</a>.</dd>
            @if ($minimumStay = \App\Support\MinimumStaySummary::text())
            <dt>Is there a minimum stay?</dt>
            <dd>Yes: {{ $minimumStay }}. The booking calendar applies the right minimum when you choose your dates.</dd>
            @endif
            <dt>Do we share the property with anyone?</dt>
            <dd>No. You rent the entire estate, including the pool and spa, game room, sports court, mini golf course and both kitchens.</dd>
            <dt>How do we book?</dt>
            <dd>Choose your dates on the live calendar to see the price and book directly. More answers are on the <a href="{{ route('faq') }}">FAQ page</a>.</dd>
        </dl>
        <p class="mt-4"><a href="{{ route('book-now') }}" class="btn btn-primary">Check dates and book direct</a></p>
    </div>
</section>

@endsection