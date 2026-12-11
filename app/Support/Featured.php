<?php

namespace App\Support;

use App\Models\Package;
use Illuminate\Support\Collection;

/** The six tours per tour type that goaussietours.com features in its menus and home page rows. */
class Featured
{
    private const SLUGS = [
        'self-drive' => ['new-zealand-queensland-coastal-discovery', 'new-zealand-kangaroo-island-coastal-discovery', 'new-zealand-tasmania-wilderness-discovery',
            'southern-treasures-new-zealand-victoria', 'new-zealand-north-island-victoria-coastal-explorer', 'from-the-pinnacles-to-broome-western-australias-great-wilderness-journey'],
        'chauffeur-driven' => ['best-of-the-northern-territory-2', 'south-west-gourmet-getaway', 'tasmanias-wild-coast-heritage-journey',
            'sydney-to-melbourne-coastal-explorer-2', 'perth-to-broome-coastal-adventure', 'discover-tropical-north-queensland'],
        'coach-tours' => ['australian-outback-explorer-2', 'discover-tasmania-flinders-island', 'southern-australia-epicurean-adventure',
            'the-ultimate-tasmania-experience', 'best-of-the-northern-territory', 'kimberley-wilderness-escape'],
    ];

    /** Published packages of a tour type: the featured six first (in order); other tours fill any gaps. */
    public static function of(string $type): Collection
    {
        static $cache = [];
        // one query per type per request; tests rebuild the app between cases
        if (isset($cache[$type]) && $cache[$type][0] === app()) {
            return $cache[$type][1];
        }
        $slugs = self::SLUGS[$type] ?? [];
        $all = Package::published()->whereHas('tourType', fn ($q) => $q->where('slug', $type))->with(['tourType', 'images'])->get();
        $list = $all->sortBy(fn ($p) => ($i = array_search($p->slug, $slugs, true)) === false ? 100 : $i)->take(6)->values();
        $cache[$type] = [app(), $list];

        return $list;
    }
}
