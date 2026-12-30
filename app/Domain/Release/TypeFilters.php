<?php

namespace App\Domain\Release;

use Illuminate\Support\Collection;

use App\Models\Release;

class TypeFilters
{
    private const TYPES = [
        'albums' => ['Albums', Release::TYPE_ALBUM],
        'eps' => ['EPs', Release::TYPE_EP],
        'singles' => ['Singles', Release::TYPE_SINGLE],
    ];

    /**
     * One filter for all releases, then one for each release type in the list.
     *
     * @param Collection $releases
     * @param string|null $selected The "type" value from the address
     * @param callable $buildUrl Takes an array of query values and returns the filter's address
     */
    public function build(Collection $releases, $selected, callable $buildUrl): array
    {
        $filters = [];

        foreach (self::TYPES as $key => [$label, $type]) {
            $matching = $releases->where('type', $type);
            if ($matching->isEmpty()) continue;

            $filters[] = [
                'Label' => $label,
                'Count' => $matching->count(),
                'Url' => $buildUrl(['type' => $key]),
                'Active' => $selected === $key,
                'Releases' => $matching,
            ];
        }

        array_unshift($filters, [
            'Label' => 'All',
            'Count' => $releases->count(),
            'Url' => $buildUrl([]),
            'Active' => !collect($filters)->contains('Active', true),
            'Releases' => $releases,
        ]);

        return $filters;
    }

    public function activeReleases(array $filters): Collection
    {
        return collect($filters)->firstWhere('Active', true)['Releases'];
    }
}
