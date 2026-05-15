<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ApprovalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PENDING PAGE
    |--------------------------------------------------------------------------
    */
    public function pending()
    {
        return view('approval.pending');
    }

    /*
    |--------------------------------------------------------------------------
    | REJECTED PAGE
    |--------------------------------------------------------------------------
    */
    public function rejected()
    {
        return view('approval.disapproved');
    }

    /*
    |--------------------------------------------------------------------------
    | DISAPPROVED PAGE
    |--------------------------------------------------------------------------
    */
    public function disapproved()
    {
        return view('approval.disapproved');
    }

    /*
    |--------------------------------------------------------------------------
    | REAL-TIME STATUS CHECK
    | Polled by JS every 3 seconds — always queries DB fresh
    |--------------------------------------------------------------------------
    */
    public function check(Request $request): JsonResponse
    {
        // fresh() = live DB query, bypasses any in-memory/session cache
        $user = $request->user()->fresh();

        return response()->json([
            'approval_status' => $user->approval_status,
        ]);
    }
}