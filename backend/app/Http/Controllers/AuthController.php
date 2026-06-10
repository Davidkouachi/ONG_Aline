<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\UploadedFile;

use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirectGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function callbackGoogle()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = DB::table('users')
            ->where('email', $googleUser->email)
            ->select('id')
            ->first();

        if (!$user) {

            $userId = DB::table('users')->insertGetId([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'login' => $googleUser->email,
                'password' => bcrypt(Str::random(16)),
                'role_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $user = DB::table('users')->where('id', $userId)->first();
        }

        Auth::loginUsingId($user->id);
        request()->session()->regenerate();

        // return redirect(env('FRONT_URL') . '/google-success?google=1');
        return redirect(env('FRONT_URL') . '/');
    }

    public function login(Request $request)
    {

         $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required']
        ]);

        if (!Auth::attempt([
            'login' => $credentials['login'],
            'password' => $credentials['password']
        ])) {
            return response()->json([
                'success' => false,
                'msg' => 'Identifiants incorrects'
            ], 201);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        $roles = DB::table('roles')
                ->where('id', $user->role_id)
                ->select('nom')
                ->first();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'login' => $user->login,
                'role' => $roles->nom ?? null,
            ],
            'msg' => 'Connexion réussie'
        ], 200);
    }

    public function resetPasswordEmail(Request $request)
    {

        $password = $request->input('password');
        $email = $request->input('email');

        $verf = DB::table('users')
                    ->where('email', $email)
                    ->exists();

        if (!$verf) {
            return response()->json([
                'info' => true,
                'msg' => 'Impossible de changer le mot de passe, veuillez contacter le service technique.'
            ], 201);
        }

        DB::beginTransaction();

        try {

            $userId = DB::table('users')
                ->where('email', $email)
                ->update([
                    'password' => password_hash($password, PASSWORD_BCRYPT),
                ]);

            DB::commit();

            return [
                'success' => true,
                'msg' => 'Opération éffectuée'
            ];

            return response()->json([
                'success' => true,
                'msg' => 'Opération éffectuée'
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e; // relance l'exception
        }

    }

    public function me()
    {
        $user = Auth::user();

        // 🔴 utilisateur non connecté
        if (!$user) {
            return response()->json([
                'user' => null,
                'authenticated' => false,
            ], 200);
        }

        $role = DB::table('roles')
            ->where('id', $user->role_id)
            ->select('nom')
            ->first();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role->nom ?? null,
                'login' => $user->login,
            ],
            'authenticated' => true,
        ], 200);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->json([
            'msg' => 'Déconnecté'
        ]);
    }

    public function logoutAllDevices(Request $request)
    {
        Auth::logoutOtherDevices($request->password);

        return response()->json([
            'msg' => 'Tous les autres appareils ont été déconnectés'
        ]);
    }
}