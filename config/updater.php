<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Repository Source
    |--------------------------------------------------------------------------
    | Use ZipRepository to avoid Git commands.
    */
'repository_source' => \Salahhusa9\Updater\RepositorySource\GithubRepository::class,
    /*
    |--------------------------------------------------------------------------
    | GitHub Authentication (Optional)
    |--------------------------------------------------------------------------
    | Leave token null for public repositories.
    */
'github_token' => env('GITHUB_TOKEN'),
'github_username' => env('GITHUB_USERNAME'),
'github_repository' => env('GITHUB_REPOSITORY'),

    /*
    |--------------------------------------------------------------------------
    | Update Options
    |--------------------------------------------------------------------------
    */
    'allow_major' => true,
    'allow_minor' => true,
    'allow_patch' => true,

    'disable_maintenance_mode' => true,

    'migrate' => true,
    'cache_clear' => true,
    'view_clear' => true,
    'config_clear' => true,
    'route_clear' => true,
    'optimize' => true,
];