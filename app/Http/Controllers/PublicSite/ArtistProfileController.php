<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;

use App\Domain\Artist\Repo as RepoArtist;

use App\Models\Artist;
use App\Models\Release;

use Illuminate\Http\Request;

class ArtistProfileController extends Controller
{
    public function __construct(
        private RepoArtist $repoArtist
    )
    {
    }

    public function show()
    {
        $request = request();
        $artistUrl = $request->artistUrl;

        $artist = $this->repoArtist->byUrl($artistUrl);
        if (!$artist) abort(404);

        $filters = $this->buildReleaseFilters($artist);
        $activeFilter = collect($filters)->firstWhere('Active', true);

        $bindings = [];
        $bindings['Artist'] = $artist;
        $bindings['Releases'] = $activeFilter['Releases'];
        $bindings['Filters'] = $filters;

        return view('public.artist-profile.show', $bindings);
    }

    /**
     * One filter for all releases, then one for each release type the artist has.
     */
    private function buildReleaseFilters(Artist $artist): array
    {
        $types = [
            'albums' => ['Albums', Release::TYPE_ALBUM],
            'eps' => ['EPs', Release::TYPE_EP],
            'singles' => ['Singles', Release::TYPE_SINGLE],
        ];

        $selected = request()->query('type');
        $filters = [];

        foreach ($types as $key => [$label, $type]) {
            $releases = $artist->releases->where('type', $type);
            if ($releases->isEmpty()) continue;

            $filters[] = [
                'Label' => $label,
                'Count' => $releases->count(),
                'Url' => route('artist-profile.show', ['artistUrl' => $artist->url, 'type' => $key]).'#releases',
                'Active' => $selected === $key,
                'Releases' => $releases,
            ];
        }

        array_unshift($filters, [
            'Label' => 'All',
            'Count' => $artist->releases->count(),
            'Url' => route('artist-profile.show', ['artistUrl' => $artist->url]).'#releases',
            'Active' => !collect($filters)->contains('Active', true),
            'Releases' => $artist->releases,
        ]);

        return $filters;
    }
}
