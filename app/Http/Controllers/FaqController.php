<?php

namespace App\Http\Controllers;

use App\Support\MinimumStaySummary;

/**
 * Booking FAQ. Minimum stays and the balance-charge timing are read from
 * the same sources the booking checkout enforces (the minimum_stays table
 * and config services.booking), so the answers stay in step with them.
 */
class FaqController extends Controller
{
    public function index()
    {
        return view('frontend.faq', [
            'minimumStay' => MinimumStaySummary::text(),
            'balanceDays' => (int) config('services.booking.balance_charge_days_before', 60),
        ]);
    }
}
