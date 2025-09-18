<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if(Auth::attempt($request->only('email', 'password'))) {

            return response()->json([
                'status' => true,
                'token' => $request->user()->createToken(name: 'auth_token')->plainTextToken
            ]);
        }
        return response()->json([
            'status' => false, 
            'name' => $request->user()->name,
            'message' => 'Credenciales inválidas'
        ]);        
    }
}
