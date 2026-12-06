<!-- Footer Start -->
<footer class="site_dark_background text-center pt-5 pb-5">
    <div class="container">
        <ul class="site_footer_nav nav justify-content-center smooth-scroll mb-4">
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/about') }}">About Us</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/the-rooms') }}">The Rooms</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/game-rooms') }}">Game Room</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/bridal-suite') }}">Bridal Suite</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/the-pool') }}">The Pool</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/miniature-golf-course') }}">Miniature Golf Course</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/the-sports-area') }}">The Sports Area</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/birds-eye') }}">Bird's Eye</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/floorplan') }}">Floor Plan</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/wineries') }}">Wineries</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/temecula') }}">Temecula</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/your-hosts') }}">Your Hosts</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/faq') }}">FAQ</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/book-now') }}">Book Now</a></li>
        </ul>
        <ul class="site_footer_nav nav justify-content-center smooth-scroll mb-4">
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/villa-fabulosa') }}">Villa Fabulosa</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/short-term-rental') }}">Short Term Rental</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/corporate-retreats') }}">Corporate Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/meditation-retreats') }}">Meditation Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/yoga-retreats') }}">Yoga Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/spiritual-retreats') }}">Spiritual Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/nature-retreats') }}">Nature Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/couples-retreats') }}">Couples Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/fitness-retreats') }}">Fitness Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/digital-detox-retreats') }}">Digital Detox Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/weight-loss-retreats') }}">Weight Loss Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/detox-retreats') }}">Detox Retreats</a></li>
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/spa-retreats') }}">Spa Retreats</a></li>
            @if (\App\Support\StayPages::published())
            <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{ url('/stays') }}">Group Stays</a></li>
            @endif
        </ul>
        <div class="row justify-content-center mb-3">
            <a href="{{ url('/airbnb') }}" class="text-danger font-weight-bold">Airbnb,</a>
            <a href="{{ url('/vrbo') }}" class="text-danger font-weight-bold">&nbsp;&nbsp;VRBO,</a>
            <a href="{{ url('/trip-advisor') }}" class="text-danger font-weight-bold">&nbsp;&nbsp;TripAdvisor,</a>
            <a href="{{ url('/booking') }}" class="text-danger font-weight-bold">&nbsp;&nbsp;Booking.com,</a>
            <a href="{{ url('/expedia') }}" class="text-danger font-weight-bold">&nbsp;&nbsp;Expedia.com</a>
        </div>
        <div class="site_footer_logo mb-4">
            <a href="#page-top" style="text-decoration: none;" aria-label="Villa Fabulosa, back to top">
                <span class="h3">Villa Fabulosa</span>
            </a>
        </div>

        {{-- Name, address and phone. Must stay identical to the Google
             Business Profile listing — local ranking depends on the match. --}}
        @php $nap = config('seo.business'); @endphp
        <address class="site_footer_nap mb-3" style="font-style: normal;">
            <span>{{ $nap['street'] }}, {{ $nap['locality'] }}, {{ $nap['region'] }} {{ $nap['postal'] }}</span>
            <span class="mx-2">&middot;</span>
            <a href="tel:{{ $nap['phone'] }}" style="color: #1da3dd;">{{ $nap['phone'] }}</a>
        </address>

        <p class="site_copyright mt-3 mb-0">&copy; {{ date('Y') }} Villa Fabulosa. All Rights Reserved</p>
    </div>
</footer>
<!-- Footer End -->
