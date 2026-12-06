<?php

namespace App\Support;

use App\Models\MinimumStay;
use Throwable;

/**
 * Plain-English summary of the minimum_stays table, e.g. "2 nights for
 * arrivals Sunday to Wednesday and 3 nights for arrivals Thursday to
 * Saturday". Shared by the FAQ and the stay pages so both always match
 * what the booking checkout enforces.
 */
class MinimumStaySummary
{
    private const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public static function text(): ?string
    {
        try {
            $nights = MinimumStay::orderBy('day_of_week')->pluck('minimum_nights', 'day_of_week')->all();
        } catch (Throwable $e) {
            return null; // never break a public page over this
        }
        if (count($nights) !== 7) {
            return null;
        }

        $parts = [];
        $start = 0;
        for ($d = 1; $d <= 7; $d++) {
            if ($d === 7 || (int) $nights[$d] !== (int) $nights[$start]) {
                $n       = (int) $nights[$start];
                $range   = $start === $d - 1 ? self::DAYS[$start] : self::DAYS[$start] . ' to ' . self::DAYS[$d - 1];
                $parts[] = $n . ' ' . ($n === 1 ? 'night' : 'nights') . ' for arrivals ' . $range;
                $start   = $d;
            }
        }

        return count($parts) === 1 ? $parts[0] : implode(', ', array_slice($parts, 0, -1)) . ' and ' . end($parts);
    }
}
