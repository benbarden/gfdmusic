<?php

namespace App\Domain\Release;

use App\Models\Artist;
use App\Models\Release;

class Repo
{
    public function byUrl(Artist $artist, $url)
    {
        return Release::where('artist_id', $artist->id)->where('url', $url)->first();
    }

    public function releaseList()
    {
        return Release::with('artist')->orderBy('release_date', 'desc')->get();
    }

    public function latest($limit)
    {
        return Release::with('artist')->orderBy('release_date', 'desc')->limit($limit)->get();
    }
}