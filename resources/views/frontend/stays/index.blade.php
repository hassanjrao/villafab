@extends('layouts.frontend')

@section('title', 'Group Stays & Vacation Rentals in Temecula Wine Country — Villa Fabulosa')
@section('description', 'Find the right Villa Fabulosa stay for your group: luxury villa, large family and group vacation rental pages for Temecula, Riverside County, SoCal, LA and OC.')

@section('head_extra')
<style>
    .stays_group { break-inside: avoid; margin-bottom: 1.5rem; }
    .stays_group h2 { font-size: 1.1rem; text-transform: capitalize; margin-bottom: .4rem; }
    .stays_group ul { list-style: none; padding: 0; margin: 0; }
    .stays_group li { margin-bottom: .2rem; }
    @media (min-width: 768px) { .stays_columns { column-count: 2; column-gap: 3rem; } }
</style>
@endsection

@section('content')

<div class="site_subheader">
    <div class="container">
        <div class="col-lg-12">
            <h1 class="mb-0">Group Stays at Villa Fabulosa</h1>
        </div>
    </div>
</div>

<section class="site_section_wrapper py-5" style="height:auto">
    <div class="container">
        <p class="lead text-center mb-5" style="max-width:52rem;margin:0 auto;">
            Villa Fabulosa is a private seven-bedroom estate in Temecula Wine Country for up to 24 guests.
            These guides cover the kinds of stays groups book here, for guests in Temecula and Riverside County,
            across Southern California, and for getaways from Los Angeles and Orange County.
        </p>

        <div class="stays_columns">
            @foreach ($groups as $group)
                <div class="stays_group">
                    <h2>{{ $group['keyword'] }}</h2>
                    <ul>
                        @foreach ($group['pages'] as $p)
                            <li><a href="{{ url($p['path']) }}">{{ $p['h1'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <p class="text-center mt-4">
            <a href="{{ route('book-now') }}" class="btn btn-primary btn-lg">Check dates &amp; book direct</a>
        </p>
    </div>
</section>

@endsection
