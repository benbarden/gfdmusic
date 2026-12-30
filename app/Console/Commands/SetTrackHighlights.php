<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Domain\Artist\Repo as ArtistRepo;
use App\Domain\Track\Repo as TrackRepo;
use App\Models\Track;

class SetTrackHighlights extends Command
{
    protected $signature = 'SetTrackHighlights';

    protected $description = 'Marks standout tracks and hidden gems. The lists here are complete: any other track is unmarked.';

    // The Spotify playlists on the All tracks page are edited by hand, so update those too.
    // Highlight => [artist URL => track URLs]
    private const HIGHLIGHTS = [
        Track::HIGHLIGHT_STANDOUT => [
            'castles-of-the-underground' => [
                'jupiter',
                'sun-rising',
            ],
            'gfd' => [
                'departure',
                'retro-nights',
                'chasing-comets',
                'watching-the-stars-go-by',
                'uncharted-territories',
                'mash',
                'nobody-understands-jeremy',
                'making-an-entrance',
                'what-i-want',
                'watch-me-walk-away',
                'aurora-borealis',
                'i-just-wanna-be-with-you',
                'wasted-on-your-love',
                'staying-out-forever',
                'find-a-place',
                'no-time',
            ],
        ],
        Track::HIGHLIGHT_HIDDEN_GEM => [
            'gfd' => [
                'seventh-road',
                'lost-in-space',
                'the-last-train',
                'psionetrics',
                'darkside',
                'eurodance',
                'clouds',
                'coral-reef',
                'check-it',
                'beyond-the-sky',
                'aquatrance',
                'lost-in-the-ocean',
            ],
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
        $markedIds = [];

        foreach (self::HIGHLIGHTS as $highlight => $artists) {
            foreach ($artists as $artistUrl => $trackUrls) {
                $artist = $this->artistRepo->byUrl($artistUrl);
                if (!$artist) {
                    $this->error('Artist not found: '.$artistUrl.'. Nothing has been unmarked.');
                    return self::FAILURE;
                }

                foreach ($trackUrls as $trackUrl) {
                    $track = $this->trackRepo->byUrl($artist, $trackUrl);
                    if (!$track) {
                        $this->error('Track not found: '.$artistUrl.'/'.$trackUrl.'. Nothing has been unmarked.');
                        return self::FAILURE;
                    }

                    $track->highlight = $highlight;
                    $track->save();
                    $markedIds[] = $track->id;
                    $this->info($highlight.': '.$track->name);
                }
            }
        }

        $unmarked = Track::whereNotNull('highlight')->whereNotIn('id', $markedIds)->update(['highlight' => null]);

        $this->info('Done! Marked: '.count($markedIds).'. Unmarked: '.$unmarked);

        return self::SUCCESS;
    }
}
