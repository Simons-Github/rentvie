<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public room grid
    |--------------------------------------------------------------------------
    |
    | The homepage listing is cached (Redis in production) per filter set.
    | Writes to rooms, properties, leases, and related inventory bump a
    | version key so occupied or unpublished rooms disappear immediately.
    |
    */

    'grid_ttl' => (int) env('CATALOG_GRID_CACHE_TTL', 300),

    'grid_per_page' => 9,

];
