<?php

namespace App\Http\Controllers;

use App\Models\MinimumStay;

/**
 * Booking FAQ. Minimum stays and the balance-charge timing are read from
 * the same sources the booking checkout enforces (the minimum_stays table
 * and config services.booking), so the answers stay in step with them.
 */
class FaqController extends Controller
{
    private const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public function index()
    {
        return view('frontend.faq', [
            'minimumStay'   => $this->minimumStaySummary(),
            'balanceDays'   => (int) config('services.booking.balance_charge_days_before', 60),
        ]);
    }

    /**
     * e.g. "2 nights for arrivals Sunday to Wednesday and 3 nights for
     * arrivals Thursday to Saturday". Null if the table is empty.
     */
    private function minimumStaySummary(): ?string
    {
        $nights = MinimumStay::orderBy('day_of_week')->pluck('minimum_nights', 'day_of_week')->all();
        if (count($nights) !== 7) {
            return null;
        }

        $parts = [];
        $start = 0;
        for ($d = 1; $d <= 7; $d++) {
            if ($d === 7 || $nights[$d] !== $nights[$start]) {
                $n     = (int) $nights[$start];
                $range = $start === $d - 1 ? self::DAYS[$start] : self::DAYS[$start] . ' to ' . self::DAYS[$d - 1];
                $parts[] = $n . ' ' . ($n === 1 ? 'night' : 'nights') . ' for arrivals ' . $range;
                $start = $d;
            }
        }

        return count($parts) === 1 ? $parts[0] : implode(', ', array_slice($parts, 0, -1)) . ' and ' . end($parts);
    }
}
