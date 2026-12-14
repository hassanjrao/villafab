@extends('layouts.frontend')

@section('title', 'Team Bonding — Villa Fabulosa')

@section('content')

    <!-- Sub Header -->
    <div class="site_subheader">
        <div class="container-fluid">
            <div class="col-lg-12">
                <div class="site_subheader_inner">
                    <a href="{{ url('/temecula') }}" class="site_arrow_link site_arrow_left" aria-label="Previous page: Temecula"><i
                            class="fa fa-arrow-circle-left fa-4x"></i></a>
                    <a href="{{ url('/instructions') }}" class="site_arrow_link site_arrow_right" aria-label="Next page: Instructions"><i
                            class="fa fa-arrow-circle-right fa-4x"></i></a>
                    <h1 class="mb-0">Team Bonding Experience</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 1 -->
    <section id="section1" class="site_section_wrapper site_section_mobile0 pb-5" style="height:auto">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <div class="site_content_box text-center">
                        <h2 class="h3 site_section_subtitle">At Villa Fabulosa</h2>
                    </div>
                    <div>
                        <p class="lead">Villa Fabulosa is the perfect place to host a series of hilarious Team Bonding
                            games. These games will surely entertain your friends and family, whether it's for a corporate
                            event or for the entire bridal party!</p>
                        <p class="lead">The cost for this 3 hour "Team Bonding" experience is $75 per person. This
                            includes the coach, all props and items for the game, and medals for the winners.</p>
                        <p class="lead">The minimum number of people is 16, and the maximum is 40.</p>
                        <p class="lead">The Team Bonding experience requires one night stay at Villa Fabulosa during the
                            week, or two nights on weekends.</p>
                        <p class="lead">This experience can also be done at a public park without reserving Villa
                            Fabulosa.</p>
                        <p class="lead">Call <a href="tel:619-578-4013">619-578-4013</a> for more information and to check
                            availability.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid px-5">
            <div class="site_teambox_row row">
                @php
                    $games = [
                        [
                            'href' => 'butt-balloon',
                            'img' => 'imgs/team-bonding/villa-fabulosa-butt-balloon.webp',
                            'title' => 'Butt Balloon',
                        ],
                        [
                            'href' => 'rope-escape',
                            'img' => 'imgs/team-bonding/villa-fabulosa-rope-escape.webp',
                            'title' => 'Untangle',
                        ],
                        [
                            'href' => 'ping-pong-in-a-cup',
                            'img' => 'imgs/team-bonding/villa-fabulosa-ping-pong-in-a-cup.webp',
                            'title' => 'Ping Pong in a Cup',
                        ],
                        [
                            'href' => 'balloon-race',
                            'img' => 'imgs/team-bonding/villa-fabulosa-balloon-race.webp',
                            'title' => 'Balloon Race',
                        ],
                        [
                            'href' => 'pass-the-ball',
                            'img' => 'imgs/team-bonding/villa-fabulosa-pass-the-ball.webp',
                            'title' => 'Pass the Ball',
                        ],
                    ];
                @endphp

                @foreach ($games as $game)
                    <div class="col mb-4">
                        <div class="site_team_box">
                            <div class="card">
                                <a href="{{ url('/' . $game['href']) }}">
                                    <img src="{{ asset('frontend/' . $game['img']) }}" class="card-img-top"
                                        alt="{{ $game['title'] }} team bonding game at Villa Fabulosa">
                                    <div class="card-body">
                                        <h3 class="h5 card-title mb-0">{{ $game['title'] }}</h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="site_teambox_row row">
                @php
                    $games2 = [
                        [
                            'href' => 'stuck-on-paper',
                            'img' => 'imgs/team-bonding/villa-fabulosa-stuck-on-paper.webp',
                            'title' => 'Stuck on Paper',
                        ],
                        [
                            'href' => 'pass-the-block',
                            'img' => 'imgs/team-bonding/villa-fabulosa-pass-the-block.webp',
                            'title' => 'Pass the Block',
                        ],
                        [
                            'href' => 'mine-fields',
                            'img' => 'imgs/team-bonding/villa-fabulosa-sports-field.webp',
                            'title' => 'Mine Fields',
                        ],
                        [
                            'href' => 'the-nuts-stacker',
                            'img' => 'imgs/team-bonding/villa-fabulosa-the-nuts-stacker.webp',
                            'title' => 'Nuts Stacker',
                        ],
                        [
                            'href' => 'legs-tied',
                            'img' => 'imgs/team-bonding/villa-fabulosa-legs-tied.webp',
                            'title' => 'Legs Tied',
                        ],
                    ];
                @endphp

                @foreach ($games2 as $game)
                    <div class="col mb-4">
                        <div class="site_team_box">
                            <div class="card">
                                <a href="{{ url('/' . $game['href']) }}">
                                    <img loading="lazy" decoding="async" src="{{ asset('frontend/' . $game['img']) }}" class="card-img-top"
                                        alt="{{ $game['title'] }} team bonding game at Villa Fabulosa">
                                    <div class="card-body">
                                        <h3 class="h5 card-title mb-0">{{ $game['title'] }}</h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
