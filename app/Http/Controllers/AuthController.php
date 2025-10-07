<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login (Request $request) {
        $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // //menghindari multiple token
        // $user->tokens()->delete();
 
        return $user->createToken($request->device_name)->plainTextToken;
    }

    public function logout (Request $request) 
    {   
        // Revoke all tokens(baik di mobile/browser dll)...
        $request->user()->tokens()->delete();;

        //hapus token yg digunakan saat sekarang
        // $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }

}
