<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Domain\Artist\Repo as ArtistRepo;
use App\Domain\Release\Repo as ReleaseRepo;

class SetReleaseSoundcloudLinks extends Command
{
    protected $signature = 'SetReleaseSoundcloudLinks';

    protected $description = 'Sets SoundCloud playlist links for releases that are missing them. Existing links are left alone.';

    // Artist URL => [release URL => SoundCloud playlist name]
    // GFD EPs are grouped by period on SoundCloud, so several share a playlist.
    private const LINKS = [
        'gfd' => [
            'november-dawn' => 'gfd-singles-eps-2020-to-2022',
            'night-sessions' => 'gfd-singles-eps-2020-to-2022',
            'turn-it-up' => 'gfd-singles-eps-2020-to-2022',
            'chasing-comets' => 'gfd-singles-eps-2020-to-2022',
            'the-last-train' => 'gfd-singles-eps-2020-to-2022',
            'mash' => 'gfd-2023',
            'down-with-it' => 'gfd-2023',
            'antarctic-sun' => 'gfd-2023',
            'epic-journey-2023' => 'gfd-2023-part-2',
        ],
        'roads-to-atlantis' => [
            'landscapes' => 'roads-to-atlantis-landscapes',
        ],
    ];

    public function __construct(
        private ArtistRepo $artistRepo,
        private ReleaseRepo $releaseRepo,
    )
    {
        parent::__construct();
    }

    public function handle()
    {
        $updated = 0;

        foreach (self::LINKS as $artistUrl => $releases) {
            $artist = $this->artistRepo->byUrl($artistUrl);
            if (!$artist) {
                $this->error('Artist not found: '.$artistUrl);
                continue;
            }

            foreach ($releases as $releaseUrl => $playlistName) {
                $release = $this->releaseRepo->byUrl($artist, $releaseUrl);
                if (!$release) {
                    $this->error('Release not found: '.$artistUrl.'/'.$releaseUrl);
                    continue;
                }
                if ($release->store_soundcloud_link) {
                    $this->line('Already set: '.$release->name);
                    continue;
                }

                $release->store_soundcloud_link = 'https://soundcloud.com/gfdmusic/sets/'.$playlistName;
                $release->save();
                $this->info('Set link for: '.$release->name);
                $updated++;
            }
        }

        $this->info('Done! Links set: '.$updated);
    }
}
