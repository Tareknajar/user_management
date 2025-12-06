<?php

namespace App\Http\Controllers;
use App\Http\Requests\loginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Response;

class AuthController extends Controller
{
    public function login(Request $request){
        $user=$request->only('email','password');
        if(! $token=JWTAuth::attempt($user)){
        return response()->json(['errore'=>'unauthorized'],401);
        }
        return Response::jwtToken($token);
    }


    public function logout(){
        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json(['message'=>'logged out'],200);
    }
}
