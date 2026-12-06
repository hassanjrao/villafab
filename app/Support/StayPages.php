<?php

namespace App\Support;

use Carbon\Carbon;
use RuntimeException;

/**
 * Keyword x location landing pages ("stays") built from resources/data/stays.
 *
 * 40 keywords (rows 2-41 of the client keyword sheet) x 5 locations = 200
 * pages. Each page combines:
 *   - an intro written for that exact keyword/location pair,
 *   - the keyword's own angle, amenities and FAQ,
 *   - the location's travel and context copy.
 *
 * The estate is in Temecula, so Los Angeles and Orange County pages are
 * framed as getaways *from* those areas rather than claiming the villa is
 * located there.
 */
class StayPages
{
    /** Keyword order follows the client sheet (rows 2-41). */
    public const KEYWORD_ORDER = [
        'luxury-villa', 'luxury-villa-rental', 'villa-rentals', 'luxury-vacation-home-rentals',
        'villa-on-rent', 'luxurious-rentals', 'luxury-villa-vacation-rentals', 'exclusive-villa-rentals',
        'rent-luxury-houses', 'villa-in-rent', 'large-vacation-rental', 'luxury-villa-holidays',
        'large-family-vacation-rentals', 'large-group-vacation-rentals', 'large-house-to-rent',
        'rent-a-mansion-for-a-weekend', 'luxury-holiday-rentals', 'private-villas-to-rent',
        'group-vacation-rentals', 'large-villa-holidays', 'large-villas-to-rent', 'large-group-rentals',
        'luxury-mansion-rentals', 'big-family-vacation-rentals', 'luxury-vacation-villas', 'large-villa',
        'large-vacation-homes-for-rent', 'large-vacation-homes', 'big-group-vacation-rentals',
        'luxury-villa-rental-companies', 'luxury-house-vacation-rentals', 'vacation-villas-for-rent',
        'large-group-vacation-homes', 'private-luxury-villas', 'big-vacation-homes',
        'family-vacation-homes-for-rent', 'big-villas-to-rent', 'big-vacation-houses',
        'large-houses-to-rent-for-weekend', 'large-group-retreat-rentals',
    ];

    public const LOCATION_ORDER = [
        'temecula-wine-country', 'riverside-county', 'southern-california', 'los-angeles', 'orange-county',
    ];

    /**
     * Rolling release: pages go live over 30 days starting on this date
     * (app timezone, America/Los_Angeles), in keyword-sheet order.
     * Days 1-20 release 7 pages each and days 21-30 release 6 each (= 200).
     * Before its date a page returns 404 and is left out of the hub,
     * sitemap and related links. Set STAY_PAGES_SHOW_ALL=true to preview all.
     */
    public const RELEASE_START = '2026-12-01';

    /** @var array|null */
    private static $cache = null;

    /** @return array<string, array> all pages keyed by slug, in sheet order */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $dir       = resource_path('data/stays');
        $keywords  = self::json("$dir/keywords-a.json") + self::json("$dir/keywords-b.json");
        $locations = self::json("$dir/locations.json");
        $amenities = self::json("$dir/amenities.json");
        $nearby    = self::json("$dir/nearby.json");

        $pages = [];
        $index = 0;
        foreach (self::KEYWORD_ORDER as $kwIndex => $kwSlug) {
            if (! isset($keywords[$kwSlug])) {
                throw new RuntimeException("Missing keyword data: $kwSlug");
            }
            $kw = $keywords[$kwSlug];
            foreach (self::LOCATION_ORDER as $locSlug) {
                $intros = self::intros($locSlug);
                $plans  = self::plans($locSlug);
                if (! isset($locations[$locSlug], $intros[$kwSlug], $plans[$kwSlug])) {
                    throw new RuntimeException("Missing location, intro or plan: $kwSlug / $locSlug");
                }
                $loc   = $locations[$locSlug];
                $intro = $intros[$kwSlug];

                $slug = self::slug($kwSlug, $locSlug, $loc['mode']);
                $i    = $index;
                $day  = self::releaseDay($index++);
                $pages[$slug] = [
                    'slug'          => $slug,
                    'release_day'   => $day,
                    'release_date'  => Carbon::parse(self::RELEASE_START)->addDays($day - 1)->toDateString(),
                    'path'          => 'stays/' . $slug,
                    'keyword'       => $kw['keyword'],
                    'keyword_slug'  => $kwSlug,
                    'location'      => $loc['name'],
                    'location_slug' => $locSlug,
                    'mode'          => $loc['mode'],
                    'h1'            => str_replace('{kw}', $kw['display'], $loc['h1_pattern']),
                    'title'         => str_replace('{kw}', $kw['display'], $loc['title_pattern']) . ' — Villa Fabulosa',
                    'description'   => self::description($intro),
                    'intro'         => $intro,
                    'keyword_block' => ['heading' => $kw['heading'], 'body' => $kw['body']],
                    'plan'          => [
                        'heading' => $loc['mode'] === 'from' ? 'Planning the trip from ' . $loc['name'] : 'Planning your stay',
                        'body'    => $plans[$kwSlug],
                    ],
                    // Alternate the two location paragraphs so pages for the
                    // same location do not all repeat identical copy.
                    'location_block'=> ['heading' => $loc['heading'], 'body' => [$loc['body'][$kwIndex % count($loc['body'])]], 'getting_here' => $loc['getting_here']],
                    'amenities'     => array_map(function ($a) use ($amenities) {
                        return $amenities[$a] + ['key' => $a];
                    }, self::amenityKeys($kw['amenities'], $locSlug)),
                    'nearby'        => self::nearby($nearby, $locSlug, $i),
                    'gallery'       => self::gallery($kw['amenities'], $i),
                    'faqs'          => [
                        $kw['faq'],
                        $loc['faq'],
                        [
                            'q' => 'How do I book Villa Fabulosa?',
                            'a' => 'Choose your dates on the live calendar on the Book Now page to see availability and the price for your stay, then book directly on this website. Please read the House Rules first and contact the host with any questions.',
                        ],
                    ],
                ];
            }
        }

        return self::$cache = $pages;
    }

    /** Pages whose release date has arrived (or all, when previewing). */
    public static function published(): array
    {
        if (config('seo.stays_show_all')) {
            return self::all();
        }

        $today = Carbon::today(config('app.timezone'))->toDateString();

        return array_filter(self::all(), function ($p) use ($today) {
            return $p['release_date'] <= $today;
        });
    }

    public static function find(string $slug): ?array
    {
        return self::published()[$slug] ?? null;
    }

    /** Day 1-30 of the rolling release for the page at this 0-based index. */
    public static function releaseDay(int $index): int
    {
        return $index < 140 ? intdiv($index, 7) + 1 : 20 + intdiv($index - 140, 6) + 1;
    }

    /**
     * Related pages: the same keyword in the other four locations, plus
     * neighbouring keywords in the same location.
     */
    public static function related(array $page): array
    {
        $all = self::published();

        $sameKeyword = array_values(array_filter($all, function ($p) use ($page) {
            return $p['keyword_slug'] === $page['keyword_slug'] && $p['slug'] !== $page['slug'];
        }));

        $i = array_search($page['keyword_slug'], self::KEYWORD_ORDER, true);
        $n = count(self::KEYWORD_ORDER);
        $sameLocation = [];
        foreach ([-3, -2, -1, 1, 2, 3] as $step) {
            $kw = self::KEYWORD_ORDER[($i + $step + $n) % $n];
            $slug = self::slug($kw, $page['location_slug'], $page['mode']);
            if (isset($all[$slug])) {
                $sameLocation[] = $all[$slug];
            }
        }

        return ['same_keyword' => $sameKeyword, 'same_location' => $sameLocation];
    }

    /** Pages grouped by keyword for the /stays hub. */
    public static function grouped(): array
    {
        $groups = [];
        foreach (self::published() as $p) {
            $groups[$p['keyword_slug']]['keyword'] = $p['keyword'];
            $groups[$p['keyword_slug']]['pages'][] = $p;
        }

        return $groups;
    }

    public static function slug(string $kwSlug, string $locSlug, string $mode): string
    {
        return $mode === 'from' ? "$kwSlug-getaway-from-$locSlug" : "$kwSlug-$locSlug";
    }

    /**
     * Opening of the intro, kept under 160 characters. A short opening
     * sentence (often a question) is joined with the next one when both fit.
     */
    private static function description(string $intro): string
    {
        $sentences = preg_split('/(?<=[.?!])\s+/', trim($intro));
        $first = $sentences[0];
        if (mb_strlen($first) < 110 && isset($sentences[1])) {
            $first .= ' ' . $sentences[1];
        }
        if (mb_strlen($first) <= 160) {
            return $first;
        }

        $cut = mb_substr($first, 0, 157);

        return rtrim(mb_substr($cut, 0, mb_strrpos($cut, ' ')), ' ,;:') . '…';
    }

    /** Three nearby wineries (rotated per page) and one local highlight. */
    private static function nearby(array $data, string $locSlug, int $i): array
    {
        $w = $data['wineries'];
        $n = count($w);
        $picks = [];
        foreach ([0, 1, 2] as $k) {
            [$name, $miles, $mins] = $w[(3 * $i + $k) % $n];
            $picks[] = "$name (about $miles, a $mins-minute drive)";
        }

        return [
            'heading' => $data['headings'][$locSlug],
            'lead'    => $data['leads'][$locSlug],
            'closest' => 'Among those closest to the estate are ' . $picks[0] . ', ' . $picks[1] . ' and ' . $picks[2] . '.',
            'extra'   => $data['extras'][$i % count($data['extras'])],
        ];
    }

    /** Photo library for the stay-page galleries (files in public/frontend/imgs). */
    private const PHOTOS = [
        'aerial'   => ['villa-fabulosa-aerial-view-04', 'villa-fabulosa-aerial-view-106', 'villa-fabulosa-aerial-view-107', 'villa-fabulosa-aerial-view-108', 'villa-fabulosa-aerial-view-110', 'villa-fabulosa-aerial-view-111'],
        'pool'     => ['villa-fabulosa-pool-13', 'villa-fabulosa-pool-30', 'villa-fabulosa-pool-31', 'villa-fabulosa-pool-33', 'villa-fabulosa-pool-34'],
        'bedroom'  => ['villa-fabulosa-bedroom-69', 'villa-fabulosa-bedroom-70', 'villa-fabulosa-bedroom-73', 'villa-fabulosa-bedroom-74', 'villa-fabulosa-bedroom-80', 'villa-fabulosa-bedroom-81', 'villa-fabulosa-master-suite-89', 'villa-fabulosa-master-suite-90'],
        'living'   => ['villa-fabulosa-living-room-05', 'villa-fabulosa-living-room-06', 'villa-fabulosa-living-room-07', 'villa-fabulosa-living-room-12', 'villa-fabulosa-living-room-56', 'villa-fabulosa-living-room-57'],
        'dining'   => ['villa-fabulosa-dining-room-09', 'villa-fabulosa-dining-room-10', 'villa-fabulosa-dining-room-11', 'villa-fabulosa-dining-room-13', 'villa-fabulosa-kitchen-07', 'villa-fabulosa-kitchen-08'],
        'game'     => ['villa-fabulosa-game-room-05', 'villa-fabulosa-game-room-13', 'villa-fabulosa-game-room-46', 'villa-fabulosa-game-room-47', 'villa-fabulosa-game-room-48'],
        'golf'     => ['villa-fabulosa-mini-golf-207', 'villa-fabulosa-mini-golf-208', 'villa-fabulosa-mini-golf-207-2', 'villa-fabulosa-mini-golf-208-2'],
        'sports'   => ['villa-fabulosa-sports-field-04', 'villa-fabulosa-sports-field-38', 'villa-fabulosa-sports-field-39', 'villa-fabulosa-sports-field-40'],
        'bathroom' => ['villa-fabulosa-bathroom-55', 'villa-fabulosa-bathroom-71', 'villa-fabulosa-bathroom-76'],
    ];

    private const PHOTO_ALT = [
        'aerial'   => 'Aerial view of the Villa Fabulosa estate in Temecula Wine Country',
        'pool'     => 'The private pool at Villa Fabulosa',
        'bedroom'  => 'A bedroom at Villa Fabulosa',
        'living'   => 'The living room at Villa Fabulosa',
        'dining'   => 'The dining room and kitchen at Villa Fabulosa',
        'game'     => 'The game room at Villa Fabulosa',
        'golf'     => 'The private miniature golf course at Villa Fabulosa',
        'sports'   => 'The sports court at Villa Fabulosa',
        'bathroom' => 'A bathroom at Villa Fabulosa',
    ];

    /** Which gallery category best shows each amenity. */
    private const AMENITY_PHOTO = [
        'pool' => 'pool', 'game-room' => 'game', 'mini-golf' => 'golf', 'sports' => 'sports',
        'outdoor-kitchen' => 'dining', 'kitchen' => 'dining', 'bedrooms' => 'bedroom', 'bridal-suite' => 'bedroom',
        'events' => 'aerial', 'wineries' => 'aerial', 'dining' => 'dining', 'team-bonding' => 'sports',
    ];

    /** Four photos: the keyword's main amenity, a bedroom, the living room and one more, rotated per page. */
    private static function gallery(array $amenityKeys, int $i): array
    {
        $cats = [self::AMENITY_PHOTO[$amenityKeys[0]] ?? 'aerial', 'bedroom', 'living'];
        foreach (['aerial', 'pool', 'dining', 'game', 'bathroom'] as $c) {
            if (! in_array($c, $cats, true)) {
                $cats[] = $c;
                break;
            }
        }
        $out = [];
        foreach ($cats as $k => $c) {
            $files = self::PHOTOS[$c];
            $out[] = [
                'src' => 'frontend/imgs/' . $files[($i + $k) % count($files)] . '.webp',
                'alt' => self::PHOTO_ALT[$c],
            ];
        }

        return $out;
    }

    /**
     * Each location features one amenity that suits it, swapped in for the
     * keyword's third card so pages for the same keyword vary by location.
     */
    private const LOCATION_AMENITY = [
        'temecula-wine-country' => 'wineries',
        'riverside-county'      => 'events',
        'southern-california'   => 'pool',
        'los-angeles'           => 'bedrooms',
        'orange-county'         => 'mini-golf',
    ];

    private static function amenityKeys(array $keys, string $locSlug): array
    {
        $extra = self::LOCATION_AMENITY[$locSlug];
        if (in_array($extra, $keys, true)) {
            return $keys;
        }
        $keys[2] = $extra;

        return $keys;
    }

    private static function plans(string $locSlug): array
    {
        static $plans = [];
        if (! isset($plans[$locSlug])) {
            $plans[$locSlug] = self::json(resource_path("data/stays/plans-$locSlug.json"));
        }

        return $plans[$locSlug];
    }

    private static function intros(string $locSlug): array
    {
        static $intros = [];

        if (! isset($intros[$locSlug])) {
            $intros[$locSlug] = self::json(resource_path("data/stays/intros-$locSlug.json"));
        }

        return $intros[$locSlug];
    }

    private static function json(string $file): array
    {
        $data = json_decode((string) file_get_contents($file), true);
        if (! is_array($data)) {
            throw new RuntimeException("Invalid JSON: $file");
        }

        return $data;
    }
}
