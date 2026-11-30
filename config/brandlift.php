<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Click-through URL
    |--------------------------------------------------------------------------
    |
    | Destination declared as `clickTag` in every HTML5 creative and used as the
    | CM360 click-through / default landing page. CM360 and the DSP audits (TTD,
    | Sonata, Amazon) require HTML5 creatives to declare a clickTag.
    |
    */

    'click_url' => env('BRANDLIFT_CLICK_URL', 'https://www.wppmedia.com/es'),

    /*
    |--------------------------------------------------------------------------
    | Delivery platforms
    |--------------------------------------------------------------------------
    |
    | Destinations offered in the first step of the creation wizard (see
    | App\Enums\BrandliftPlatform). Disabled platforms are shown as
    | "coming soon" and rejected by the API.
    |
    */

    'platforms' => [
        'zip' => ['enabled' => true],
        'cm360' => ['enabled' => true],
        'dv360' => ['enabled' => (bool) env('BRANDLIFT_DV360_ENABLED', false)],
    ],

    /*
    |--------------------------------------------------------------------------
    | Markets
    |--------------------------------------------------------------------------
    |
    | Single source of truth for the markets the platform supports. `name` is
    | the label shown in the UI; `country` is the ASCII name used to find the
    | "Xaxis {country}" site in CM360.
    |
    */

    'markets' => [
        'PE' => ['name' => 'Perú', 'country' => 'Peru'],
        'PRI' => ['name' => 'Puerto Rico', 'country' => 'Puerto Rico'],
        'ARG' => ['name' => 'Argentina', 'country' => 'Argentina'],
        'MIA' => ['name' => 'Miami', 'country' => 'Miami'],
        'MEX' => ['name' => 'México', 'country' => 'Mexico'],
        'CHL' => ['name' => 'Chile', 'country' => 'Chile'],
        'COL' => ['name' => 'Colombia', 'country' => 'Colombia'],
        'ECU' => ['name' => 'Ecuador', 'country' => 'Ecuador'],
    ],

];
