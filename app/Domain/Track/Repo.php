<?php

namespace App\Domain\Track;

use App\Models\Artist;
use App\Models\Track;

class Repo
{
    public function byUrl(Artist $artist, $url)
    {
        return Track::where('artist_id', $artist->id)->where('url', $url)->first();
    }

    public function byName(Artist $artist, $name)
    {
        return Track::where('artist_id', $artist->id)->where('name', $name)->first();
    }

    /**
     * Oldest first. Tracks are added as they're released, so the id gives the order.
     */
    public function byArtist(Artist $artist)
    {
        return Track::with('artist')->where('artist_id', $artist->id)->orderBy('id')->get();
    }

    public function trackList()
    {
        return Track::with(['artist', 'releaseTracks.release.artist'])->orderBy('id', 'desc')->get();
    }
}