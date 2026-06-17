<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Domain\Artist\Repo as ArtistRepo;

class SetArtistStoreLinks extends Command
{
    protected $signature = 'SetArtistStoreLinks';

    protected $description = 'Sets store links for artists.';

    public function __construct(
        private ArtistRepo $artistRepo,
    )
    {
        parent::__construct();
    }

    public function handle()
    {
        // Castles of the Underground
        $artist = $this->artistRepo->byUrl('castles-of-the-underground');
        if ($artist) {
            $artist->store_spotify_link = 'https://open.spotify.com/artist/7HHWXiXPLNlTcJBvcHKy8Z?si=estj58_xTJexhGQgTSOsqw';
            $artist->store_apple_link = 'https://music.apple.com/us/artist/castles-of-the-underground/1885759424';
            $artist->store_amazon_link = 'https://music.amazon.co.uk/artists/B0GSVCM8Q1/castles-of-the-underground';
            $artist->store_youtube_link = 'https://music.youtube.com/channel/UCcMWqIqZaFe0TRyUt1yibfQ';
            $artist->save();
            $this->info('Set store links for: Castles of the Underground');
        }

        $this->info('Done!');
    }
}
