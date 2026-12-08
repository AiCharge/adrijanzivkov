<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Competition Applications
    |--------------------------------------------------------------------------
    |
    | Teams can apply until this moment, written in Skopje time. After it the
    | page says that applications are closed and the form is refused.
    |
    */

    'applications_close_at' => env('COMPETITION_APPLICATIONS_CLOSE_AT', '2026-12-17 23:59:59'),

    /*
    | The home page mentions the competition until it has ended.
    */

    'ends_at' => env('COMPETITION_ENDS_AT', '2026-12-22 18:30:00'),

    'timezone' => 'Europe/Skopje',

    'min_members' => 3,

    'max_members' => 5,

];
