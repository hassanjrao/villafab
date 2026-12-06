{{-- Photo and description for one team bonding game. $slug is the game key in resources/data/games.json. --}}
@php
    $games = json_decode(file_get_contents(resource_path('data/games.json')), true);
    $game  = $games[$slug];
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8 mb-4">
        <img src="{{ asset($game['photo']) }}" alt="{{ $game['alt'] }}" class="img-fluid rounded d-block mx-auto" style="max-height:620px;width:auto" loading="eager" decoding="async">
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <p class="lead">{{ $game['intro'] }}</p>

        <h3 class="h4 mt-4">How it works</h3>
        <ul>
            @foreach ($game['how'] as $step)
                <li>{{ $step }}</li>
            @endforeach
        </ul>
        <p>{{ $game['builds'] }} Your coach explains the exact rules and scoring before each round.</p>

        <h3 class="h4 mt-4">Book the team bonding experience</h3>
        <p>{{ $game['name'] }} is one of ten games in Villa Fabulosa's coached Team Bonding experience: about 3 hours of games for groups of 16 to 40, at $75 per person, including the coach, all props and medals for the winners. It is available with a one-night stay during the week or a two-night stay at weekends, and can also be run at a public park without reserving the villa. Call <a href="tel:6195784013">619-578-4013</a> for details and availability.</p>

        <h3 class="h5 mt-4">The other games</h3>
        <p>
            @foreach ($games as $key => $other)
                @if ($key !== $slug)
                    <a href="{{ url('/' . $key) }}" class="mr-3 d-inline-block">{{ $other['name'] }}</a>
                @endif
            @endforeach
        </p>

        <p class="mt-4">
            <a href="{{ url('/team-bonding') }}" class="btn btn-outline-primary mr-2 mb-2">All team bonding games</a>
            <a href="{{ route('book-now') }}" class="btn btn-primary mb-2">Check dates &amp; book</a>
        </p>
    </div>
</div>
