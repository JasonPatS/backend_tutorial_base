<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
    public function registerStepTwo(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8'
        ]);

        $tempUser = DB::table('temporary_registrations')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$tempUser) {
            return response()->json([
                'message' => '無効なトークン、またはメールアドレスです。'
            ], 400);
        }

        if (now()->greaterThan($tempUser->expires_at)) {
            DB::table('temporary_registrations')->where('email', $request->email)->delete();

            return response()->json([
                'message' => 'トークンの有効期限が切れています。もう一度最初からやり直してください。'
            ], 400);
        }

        DB::table('users')->insert([
            'name' => 'New User',
            'email' => $request->email,
            'email_verified_at' => now(),
            'password' => Hash::make($request->password),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('temporary_registrations')->where('email', $request->email)->delete();

        return response()->json([
            'message' => '本登録が完了しました。'
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'メールアドレスまたはパスワードが間違っています。'
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'ログインに成功しました。',
            'token' => $token
        ], 200);
    }
}
