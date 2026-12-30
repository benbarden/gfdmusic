<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;

use App\Domain\Artist\Repo as RepoArtist;
use App\Domain\Release\TypeFilters;

use Illuminate\Http\Request;

class ArtistProfileController extends Controller
{
    public function __construct(
        private RepoArtist $repoArtist,
        private TypeFilters $typeFilters
    )
    {
    }

    public function show()
    {
        $request = request();
        $artistUrl = $request->artistUrl;

        $artist = $this->repoArtist->byUrl($artistUrl);
        if (!$artist) abort(404);

        $filters = $this->typeFilters->build(
            $artist->releases,
            $request->query('type'),
            fn (array $query) => route('artist-profile.show', ['artistUrl' => $artist->url] + $query).'#releases'
        );

        $bindings = [];
        $bindings['Artist'] = $artist;
        $bindings['Releases'] = $this->typeFilters->activeReleases($filters);
        $bindings['Filters'] = $filters;

        return view('public.artist-profile.show', $bindings);
    }
}
