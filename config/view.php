<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most templating systems load templates from disk. Here you may specify
    | an array of paths that should be checked for your views. Of course
    | the usual Laravel framework views are typically loaded from the
    | framework/views directory, just like all other framework views.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | This option determines where all the compiled Blade views will be
    | stored for your application. Typically, this is within the
    | storage directory. However, as usual, you are free to change
    | this value to any location on your server that may be
    | accessible by your web server, but not require
    | authentication to obtain the content.
    |
    */

    'compiled' => realpath(storage_path('framework/views')),

];
