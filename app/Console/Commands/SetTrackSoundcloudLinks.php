<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Domain\Artist\Repo as ArtistRepo;
use App\Domain\Track\Repo as TrackRepo;

class SetTrackSoundcloudLinks extends Command
{
    protected $signature = 'SetTrackSoundcloudLinks';

    protected $description = 'Sets SoundCloud links for tracks that are missing them. Existing links are left alone.';

    // Artist URL => [track URL => SoundCloud page name]
    private const LINKS = [
        'castles-of-the-underground' => [
            'jupiter' => 'jupiter',
            'sun-rising' => 'sun-rising',
        ],
        'gfd' => [
            'wasted-on-your-love' => 'wasted-on-your-love',
            'no-time' => 'no-time',
            'find-a-place' => 'find-a-place',
            'lights-go-down' => 'lights-go-down',
            'ground-zero' => 'ground-zero',
            'breaking-out' => 'breaking-out',
            'narrow-margins' => 'narrow-margins',
            'darkside-beat' => 'darkside-beat',
            'first-midnight' => 'first-midnight',
            'why-dont-we-go-somewhere' => 'why-dont-we-go-somewhere',
            'lost-in-the-ocean' => 'lost-in-the-ocean',
            'the-high-road' => 'the-high-road',
            'far-away' => 'far-away',
        ],
        'roads-to-atlantis' => [
            'orchestral-night' => 'orchestral-night',
            '75' => '75-remix',
            'backstreet-breakfast-bar' => 'backstreet-breakfast-bar',
            'pillars-of-ice' => 'pillars-of-ice',
            'journeys' => 'journeys',
            'apocrypha' => 'apocrypha',
            'haunted-forest' => 'haunted-forest',
            'take-my-hand' => 'take-my-hand',
            'disappearing-horizon' => 'disappearing-horizon',
        ],
    ];

    public function __construct(
        private ArtistRepo $artistRepo,
        private TrackRepo $trackRepo,
    )
    {
        parent::__construct();
    }

    public function handle()
    {
        $updated = 0;

        foreach (self::LINKS as $artistUrl => $tracks) {
            $artist = $this->artistRepo->byUrl($artistUrl);
            if (!$artist) {
                $this->error('Artist not found: '.$artistUrl);
                continue;
            }

            foreach ($tracks as $trackUrl => $soundcloudName) {
                $track = $this->trackRepo->byUrl($artist, (string) $trackUrl);
                if (!$track) {
                    $this->error('Track not found: '.$artistUrl.'/'.$trackUrl);
                    continue;
                }
                if ($track->store_soundcloud_link) {
                    $this->line('Already set: '.$track->name);
                    continue;
                }

                $track->store_soundcloud_link = 'https://soundcloud.com/gfdmusic/'.$soundcloudName;
                $track->save();
                $this->info('Set link for: '.$track->name);
                $updated++;
            }
        }

        $this->info('Done! Links set: '.$updated);
    }
}
