<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Jobs\SendWelcomeEmail;


class AuthController extends Controller
{
    public function users()
    {
        $users = User::select('id', 'name', 'email')->get();

        return response()->json([
            'message' => 'Users fetched successfully',
            'users' => $users
        ]);
    }
    public function register(Request $request){
       $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'required|email|unique:users,email',
         'password' => 'required|string|min:8|confirmed',
         'role' => 'employee',
       ]);

       $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),

       ]);
       SendWelcomeEmail::dispatch($user);

       $token = $user->createToken('api-token')->plainTextToken;

       return response()->json([
        'message' => 'User register successfully',
        'token' => $token,
        'user' => $user

       ],201);
    }

    public function login(Request $request){
         $request->validate([
         'email' => 'required|email',
         'password' => 'required|string',
       ]);
        

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid Credentials'
            ], 401);
        }
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'User Login Successfully',
            'token' => $token,
            'user' => $user
        ], 200);

    }
}
