<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $modelUser; 

    public function __construct()
    {
        $this->modelUser = new User();
    }

    public function register(Request $request)
    {
        try {

            $validation = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|unique:user,email',
                'password' => 'required|string|min:8',
                'phone' => 'required|string|max:20',
            ]);

            $obj = new User([
                'name' => $validation['name'],
                'email' => $validation['email'],
                'password' => Hash::make($validation['password']),
                'phone' => $validation['phone'],
                'id_role' => 2
            ]);

            $user = $this->modelUser->createUser($obj);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Usuario registrado con exito',
                'access_token' => $token,
                'token_type' => 'Bearer'
            ], 201);

        } catch (Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Credenciales inválidas',
            ], 401);
        }

        $user = Auth::user();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Acceso concedido',
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'success'
        ]);
    }
}
