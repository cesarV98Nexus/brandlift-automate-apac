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
