<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Ruta del manifest
    |--------------------------------------------------------------------------
    |
    | Laravel busca por defecto `public/build/manifest.json`. Si Vite genera
    | la carpeta `.vite` dentro de build, aquí puedes indicarle la ruta exacta.
    |
    */

    'build_path' => env('VITE_BUILD_PATH', 'build/.vite'),
];
