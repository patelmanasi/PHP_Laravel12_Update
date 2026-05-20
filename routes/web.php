<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UpdateHistoryController;
use App\Models\UpdateHistory;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Update History Page
|--------------------------------------------------------------------------
*/
Route::get('/update-history', [UpdateHistoryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Check Latest Version from GitHub
|--------------------------------------------------------------------------
*/
Route::get('/check-version', function () {

    $current = config('app.version');
    $latest = $current;

    try {
        $response = Http::withToken(env('GITHUB_TOKEN'))
            ->get('https://api.github.com/repos/' .
                env('GITHUB_USERNAME') . '/' .
                env('GITHUB_REPOSITORY') .
                '/releases/latest'
            );

        if ($response->successful() && isset($response->json()['tag_name'])) {
            $latest = $response->json()['tag_name'];
        }

    } catch (\Exception $e) {
        \Log::error('Version check failed: ' . $e->getMessage());
    }

    return view('check-version', compact('current', 'latest'));
});

/*
|--------------------------------------------------------------------------
| Seed Dummy Update History
|--------------------------------------------------------------------------
*/

Route::get('/update-history',[UpdateHistoryController::class, 'index']);

Route::get('/check-version', function () {

    $current = config('app.version');

    $latest = $current;

    try {

        $response = Http::withToken(
            env('GITHUB_TOKEN')
        )->get(
            'https://api.github.com/repos/' .
                env('GITHUB_USERNAME') . '/' .
                env('GITHUB_REPOSITORY') .
                '/releases/latest'
        );

        if (
            $response->successful() &&
            isset($response->json()['tag_name'])
        ) {

            $latest = $response->json()['tag_name'];
        }
    } catch (\Exception $e) {

        \Log::error(
            'Version check failed: ' .
                $e->getMessage()
        );
    }

    return view(
        'check-version',
        compact(
            'current',
            'latest'
        )
    );
});

Route::get('/seed', function () {

    if (UpdateHistory::count() == 0) {

        UpdateHistory::create([

            'old_version' => 'v1.0.0',
            'new_version' => config('app.version'),
            'status' => 'Success',
            'duration' => rand(3, 8)
        ]);

        UpdateHistory::create([
            'old_version' => config('app.version'),
            'new_version' => 'v1.0.2',
            'status' => 'Failed',
            'duration' => rand(3, 8)
]);

        return "Dummy update data inserted successfully";
    }

    return "Data already exists";
});
