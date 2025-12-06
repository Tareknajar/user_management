<?php

namespace App\Providers;

use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;
use Tymon\JWTAuth\Facades\JWTAuth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Response::macro('jwtToken',function($token){
         return response()->json([
          'access_token'=>$token,
          'expires_in'=>JWTAuth::factory()->getTTL()*60,
          'user'=>UserResource::make(Auth::user()),
         ]);
        });

    }
}
