<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Git Path
    |--------------------------------------------------------------------------
    | Optional. Path to git binary, leave null to auto-detect.
    */
    'git_path' => null,

    /*
    |--------------------------------------------------------------------------
    | Repository Source
    |--------------------------------------------------------------------------
    | We are using GithubRepository class to fetch releases from GitHub.
    */
    'repository_source' => \Salahhusa9\Updater\RepositorySource\GithubRepository::class,

    /*
    |--------------------------------------------------------------------------
    | GitHub Authentication (Optional)
    |--------------------------------------------------------------------------
    | Leave token null for public repositories.
    */
    'github_token' => null,
    'github_username' => 'PatelManasi',           // your GitHub username
    'github_repository' => 'PHP_Laravel12_Update',// public repo name

    /*
    |--------------------------------------------------------------------------
    | Update Options
    |--------------------------------------------------------------------------
    | Post-update tasks, maintenance mode, cache clearing, migrations etc.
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