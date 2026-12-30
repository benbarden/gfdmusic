<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;

use App\Domain\Track\Repo as RepoTrack;
use App\Domain\Release\Repo as RepoRelease;
use App\Domain\Release\TypeFilters;

use App\Models\Track;

use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function __construct(
        private RepoTrack $repoTrack,
        private RepoRelease $repoRelease,
        private TypeFilters $typeFilters
    )
    {

    }

    public function releases()
    {
        $filters = $this->typeFilters->build(
            $this->repoRelease->releaseList(),
            request()->query('type'),
            fn (array $query) => route('catalogue.releases', $query)
        );

        $bindings = [];

        $bindings['Releases'] = $this->typeFilters->activeReleases($filters);
        $bindings['Filters'] = $filters;

        return view('public.catalogue.releases', $bindings);
    }

    public function tracks()
    {
        $allTracks = $this->repoTrack->trackList();
        $standouts = $allTracks->where('highlight', Track::HIGHLIGHT_STANDOUT);
        $hiddenGems = $allTracks->where('highlight', Track::HIGHLIGHT_HIDDEN_GEM);

        $show = request()->query('show');
        $tracks = match ($show) {
            'standouts' => $standouts,
            'hidden-gems' => $hiddenGems,
            default => $allTracks,
        };

        $bindings = [];

        $bindings['Tracks'] = $tracks;
        $bindings['Show'] = $show;
        $bindings['Filters'] = [
            [
                'Label' => 'All',
                'Count' => $allTracks->count(),
                'Url' => route('catalogue.tracks'),
                'Active' => $tracks === $allTracks,
            ],
            [
                'Label' => '⭐ Standouts',
                'Count' => $standouts->count(),
                'Url' => route('catalogue.tracks', ['show' => 'standouts']),
                'Active' => $tracks === $standouts,
            ],
            [
                'Label' => '💎 Hidden gems',
                'Count' => $hiddenGems->count(),
                'Url' => route('catalogue.tracks', ['show' => 'hidden-gems']),
                'Active' => $tracks === $hiddenGems,
            ],
        ];

        return view('public.catalogue.tracks', $bindings);
    }
}
