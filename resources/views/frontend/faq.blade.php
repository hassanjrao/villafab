@extends('layouts.frontend')

@section('title', 'FAQ: Booking Villa Fabulosa in Temecula Wine Country — Villa Fabulosa')
@section('description', 'Answers about booking Villa Fabulosa: guest numbers, minimum stays, deposits and payment, private events for up to 125, location and what is included.')

@section('head_extra')
<style>
    .faq_section { max-width: 52rem; margin: 0 auto; }
    .faq_section dt { font-weight: 700; margin-top: 1.4rem; }
    .faq_section dd { margin-left: 0; }
</style>
@endsection

@section('content')

<div class="site_subheader">
    <div class="container">
        <div class="col-lg-12">
            <h1 class="mb-0">Frequently Asked Questions</h1>
        </div>
    </div>
</div>

<section class="site_section_wrapper py-5" style="height:auto">
    <div class="container faq_section">

        <h2 class="h3">The house</h2>
        <dl>
            <dt>How many guests can stay at Villa Fabulosa?</dt>
            <dd>Up to 24 guests. The estate has 7 bedrooms with 12 beds and 5.5 bathrooms. See <a href="{{ route('the-rooms') }}">the rooms</a> and the <a href="{{ route('floorplan') }}">floor plan</a> to plan where everyone sleeps.</dd>

            <dt>Do we have the whole property to ourselves?</dt>
            <dd>Yes. You rent the entire estate, so the pool and spa, game room, sports court, mini golf course and indoor and outdoor kitchens are for your group only.</dd>

            <dt>What is there to do on the property?</dt>
            <dd>A private pool with two Baja shelves and an 8' × 12' spa, an 18-hole miniature golf course, a pickleball and basketball court, bocce, volleyball and badminton, a play area for children, and a game room with full-size arcades, air hockey, foosball, shuffleboard, a poker table and a professional pool table. The outdoor kitchen has two pizza ovens, a teppanyaki grill and a BBQ beside a pergola that seats 20.</dd>

            <dt>Is the kitchen equipped for a large group?</dt>
            <dd>Yes. The <a href="{{ route('kitchen') }}">kitchen</a> is equipped to cater for the whole group, and the house has washers and dryers. A guest guide explains every appliance, from the coffee machines to the pizza oven, on the <a href="{{ route('instructions') }}">instructions page</a>.</dd>
        </dl>

        <h2 class="h3 mt-5">Booking and payment</h2>
        <dl>
            <dt>How do I book?</dt>
            <dd>Choose your dates on the live calendar to see availability and the price for your stay, then book directly on this website. Booking direct means no booking-platform service fee. Please read the House Rules before booking and contact the host with any questions.</dd>

            @if ($minimumStay)
            <dt>Is there a minimum stay?</dt>
            <dd>Yes: {{ $minimumStay }}. The calendar applies the right minimum automatically when you pick your dates.</dd>
            @endif

            <dt>Do I have to pay everything up front?</dt>
            <dd>If your check-in is more than {{ $balanceDays }} days away, you can choose to pay 50% when you book and have the remaining 50% charged automatically {{ $balanceDays }} days before check-in. For stays closer than that, the full amount is paid when you book.</dd>
        </dl>

        <h2 class="h3 mt-5">Events and groups</h2>
        <dl>
            <dt>Can we host an event or party?</dt>
            <dd>Yes, private events are possible when you book at least two nights. The backyard converts into an event space seating up to 125 guests. An event fee of $750 applies for up to 50 guests and $1,500 for more than 50, which covers extra cleaning, wear and a parking attendant. Caterers must be approved vendors of Villa Fabulosa, and tables, chairs and linens are available at a reduced rate. See <a href="{{ route('events') }}">events</a> and contact the host to plan.</dd>

            <dt>Is the villa suitable for corporate retreats?</dt>
            <dd>Yes. Groups of 16 to 40 can add a coached <a href="{{ route('team-bonding') }}">team bonding programme</a> with all props, games and medals included, and the living, dining and outdoor spaces work for sessions and shared meals. See <a href="{{ route('corporate-retreats') }}">corporate retreats</a>.</dd>
        </dl>

        <h2 class="h3 mt-5">Location</h2>
        <dl>
            <dt>Where is Villa Fabulosa?</dt>
            <dd>At 39575 Camino Del Vino, Temecula, CA 92592, in the centre of Temecula's Winery Loop in Riverside County. More than 55 wineries are nearby. See <a href="{{ route('maps') }}">maps and directions</a>.</dd>

            <dt>How far is it from Los Angeles, Orange County and San Diego?</dt>
            <dd>Roughly 85 to 90 miles from downtown Los Angeles, 50 to 60 miles from most of Orange County and about 60 miles from San Diego. Drive times depend heavily on traffic, so check a live map before you leave.</dd>
        </dl>

        <p class="mt-5"><a href="{{ route('book-now') }}" class="btn btn-primary btn-lg">Check dates &amp; book direct</a></p>
    </div>
</section>

@endsection
