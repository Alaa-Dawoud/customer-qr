<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MembershipController extends Controller
{
    public function validateMembership($membershipNumber)
    {
        $user = User::where('membership_number', $membershipNumber)
            ->where('expired_at', '>', now())
            ->first();

        if ($user) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'expired_at' => $user->expired_at,
                    'membership_number' => $user->membership_number
                ]
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid or expired membership number.'
        ], 404);
    }
}
