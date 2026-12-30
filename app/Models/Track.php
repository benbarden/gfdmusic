<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Track extends Model
{
    use HasFactory;

    const HIGHLIGHT_STANDOUT = 'Standout';
    const HIGHLIGHT_HIDDEN_GEM = 'Hidden gem';

    protected $table = 'tracks';

    protected $fillable = ['name', 'url', 'artist_id', 'blurb', 'highlight',
        'store_spotify_link', 'store_soundcloud_link', 'store_youtube_link', 'store_apple_link', 'store_amazon_link', 'store_bandcamp_link'];

    public function artist(): HasOne
    {
        return $this->hasOne(Artist::class, 'id', 'artist_id');
    }

    public function releaseTracks(): HasMany
    {
        return $this->hasMany(ReleaseTrack::class, 'track_id', 'id');
    }

    /**
     * The one release to show for a track that's on several. An album wins, then an EP.
     */
    public function mainRelease(): ?Release
    {
        $releases = $this->releaseTracks->pluck('release')->filter();

        return $releases->firstWhere('type', Release::TYPE_ALBUM)
            ?? $releases->firstWhere('type', Release::TYPE_EP)
            ?? $releases->first();
    }

    /**
     * The release used for previous / next links. Tracks only released as a single have nowhere
     * to go, so they return null.
     */
    public function navigationRelease(): ?Release
    {
        $release = $this->mainRelease();

        return $release?->type == Release::TYPE_SINGLE ? null : $release;
    }
}
