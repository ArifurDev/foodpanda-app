<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class SSOController extends Controller
{
        public function ssoLogin(Request $request)
    {
        try {
            $token = $request->token;

            $user = JWTAuth::setToken($token)->authenticate();
            
            if (!$user) {
                return redirect('http://ecommerce-app.test')->with('error', 'User not found');
            }

            Auth::login($user);

            return redirect('/dashboard');

        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid Token'], 401);
        }
    }
}
