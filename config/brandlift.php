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

];
