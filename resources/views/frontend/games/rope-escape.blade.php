@extends('layouts.frontend')

@section('title', 'Untangle (Rope Escape) — Villa Fabulosa')

@section('content')

    <!-- Sub Header -->
    <div class="site_subheader">
        <div class="container">
            <div class="col-lg-12">
                <h1 class="mb-0">Untangle (Rope Escape)</h1>
            </div>
        </div>
    </div>

    <!-- Section 1 -->
    <section id="section1" class="site_section_wrapper site_section_mobile0 py-5" style="height:auto">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8 text-center">
                    <a href="{{ url('/team-bonding') }}" class="btn btn-outline-primary mb-3">&larr; Back to Team
                        Bonding</a>
                    <h2>Untangle (Rope Escape)</h2>
                </div>
            </div>
            @include('frontend.games.partials.game', ['slug' => 'rope-escape'])
        </div>
    </section>

@endsection
