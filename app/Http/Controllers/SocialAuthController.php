<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Socialite;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SocialAuthController extends Controller
{

    public function authenticate(): JsonResponse
    {
        return response()->json([
            'message' => 'Social network redirect link',
            'link' => Socialite::driver('github')->stateless()->redirect()->getTargetUrl()
        ]);
    }

    public function authCallback(): JsonResponse
    {
        $user = Socialite::driver('github')->stateless()->user();

        return response()->json([
            'message' => 'Auth user github account information',
            'user' => $user
        ]);
    }
}
