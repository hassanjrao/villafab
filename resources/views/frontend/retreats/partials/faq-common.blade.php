<dt>How many people can stay?</dt>
<dd>Up to 24 guests in 7 bedrooms with 12 beds and 5.5 bathrooms. See <a href="{{ route('the-rooms') }}">the rooms</a> and the <a href="{{ route('floorplan') }}">floor plan</a>.</dd>
<dt>Do we have the property to ourselves?</dt>
<dd>Yes. You rent the entire estate, including the pool and spa, game room, sports court, mini golf course and both kitchens.</dd>
@if ($minimumStay = \App\Support\MinimumStaySummary::text())
<dt>Is there a minimum stay?</dt>
<dd>Yes: {{ $minimumStay }}. The booking calendar applies the right minimum when you choose your dates.</dd>
@endif
<dt>How far is it from Los Angeles, Orange County and San Diego?</dt>
<dd>About 85 to 90 miles from downtown Los Angeles, 50 to 60 miles from most of Orange County and about 60 miles from San Diego. See <a href="{{ route('maps') }}">maps and directions</a>.</dd>
