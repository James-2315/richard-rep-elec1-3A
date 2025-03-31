<?php

// namespace App\Http\Controllers;

// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Http\Request;

// class AuthController extends Controller
// {
//     public function register(Request $request)
//     {
//         DB::table('customers')->insert([
//             'name' => $request->name,
//             'email' => $request->email,
//             'password' => Hash::make($request->password),
//             'created_at' => now(),
//             'updated_at' => now(),
//         ]);
//         return response()->json(['message' => 'User registered successfully']);
//     }

//     public function login(Request $request)
//     {
//         $user = DB::table('customers')->where('email', $request->email)->first();
//         if ($user && Hash::check($request->password, $user->password)) {
//             session(['user_id' => $user->id]);
//             return response()->json(['message' => 'Login successful']);
//         }
//         return response()->json(['error' => 'Invalid credentials'], 401);
//     }

//     public function logout()
//     {
//         session()->forget('user_id');
//         return response()->json(['message' => 'Logged out successfully']);
//     }
// }

