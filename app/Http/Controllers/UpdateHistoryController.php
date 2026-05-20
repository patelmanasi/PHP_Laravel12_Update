<?php

namespace App\Http\Controllers;

use App\Models\UpdateHistory;

class UpdateHistoryController extends Controller
{
    public function index()
    {
        $updates=UpdateHistory::latest()->get();

        $total=UpdateHistory::count();

        $success=UpdateHistory::where(
            'status',
            'Success'
        )->count();

        $failed=UpdateHistory::where(
            'status',
            'Failed'
        )->count();

        return view(
            'update-history',
            compact(
                'updates',
                'total',
                'success',
                'failed'
            )
        );
    }
}