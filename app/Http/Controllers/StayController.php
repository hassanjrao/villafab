<?php

namespace App\Http\Controllers;

use App\Support\MinimumStaySummary;
use App\Support\StayPages;

/**
 * Keyword x location landing pages under /stays. Content lives in
 * resources/data/stays and is assembled by App\Support\StayPages.
 */
class StayController extends Controller
{
    public function index()
    {
        // The hub stays hidden until the first page's release date.
        abort_if(StayPages::published() === [], 404);

        return view('frontend.stays.index', [
            'groups'    => StayPages::grouped(),
            'locations' => StayPages::LOCATION_ORDER,
        ]);
    }

    public function show(string $slug)
    {
        $page = StayPages::find($slug);
        abort_if($page === null, 404);

        return view('frontend.stays.show', [
            'page'        => $page,
            'related'     => StayPages::related($page),
            'minimumStay' => MinimumStaySummary::text(),
        ]);
    }
}
