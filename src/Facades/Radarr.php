<?php

namespace MartinCamen\LaravelRadarr\Facades;

use Illuminate\Support\Facades\Facade;
use MartinCamen\ArrCore\Actions\SystemActions;
use MartinCamen\ArrCore\Actions\WantedActions;
use MartinCamen\Radarr\Actions\CalendarActions;
use MartinCamen\Radarr\Actions\CommandActions;
use MartinCamen\Radarr\Actions\DownloadActions;
use MartinCamen\Radarr\Actions\HistoryActions;
use MartinCamen\Radarr\Actions\MovieActions;
use MartinCamen\Radarr\Client\RadarrApiClientInterface;
use MartinCamen\Radarr\Radarr as CoreRadarr;
use MartinCamen\Radarr\Testing\RadarrFake;

/**
 * Laravel Facade for the Radarr SDK.
 *
 * All methods return Action classes that provide chainable access to functionality:
 * - Radarr::movies()->all()     - Get all movies
 * - Radarr::movies()->find(123) - Get movie by ID
 * - Radarr::downloads()->all()  - Get all downloads
 * - Radarr::system()->status()  - Get system status
 *
 * @method static MovieActions movies()
 * @method static DownloadActions downloads()
 * @method static SystemActions system()
 * @method static CalendarActions calendar()
 * @method static HistoryActions history()
 * @method static WantedActions wanted()
 * @method static CommandActions command()
 * @method static RadarrApiClientInterface api()
 *
 * @see CoreRadarr
 */
class Radarr extends Facade
{
    /**
     * Replace the bound instance with a fake.
     *
     * @param array<string, mixed> $responses
     */
    public static function fake(array $responses = []): RadarrFake
    {
        static::swap($radarrFake = new RadarrFake($responses));

        return $radarrFake;
    }

    protected static function getFacadeAccessor(): string
    {
        return 'radarr';
    }
}
