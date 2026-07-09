<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function registerStepOne(Request $request)
    {
        $request->validate(['email' => 'required|email|unique:users,email']);

        $token = Str::random(32);
        DB::table('temporary_registrations')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'expires_at' => now()->addHour(),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
        Mail::raw("Your registration token is: {$token}", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Your Registration Access Token');
        });
        return response()->json([
            'message' => 'トークンをメールで送信しました。Mailpitを確認してください。'
        ], 200);
    }
}
