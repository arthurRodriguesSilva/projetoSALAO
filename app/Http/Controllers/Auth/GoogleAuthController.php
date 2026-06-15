<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! config('services.google.client_id')
            || ! config('services.google.client_secret')
            || ! config('services.google.redirect')) {
            return redirect()->route('login')
                ->with('error', 'O login com Google ainda não foi configurado.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email = Str::lower((string) $googleUser->getEmail());

            if ($email === '') {
                return redirect()->route('login')
                    ->with('error', 'O Google não forneceu um e-mail válido.');
            }

            $user = DB::transaction(function () use ($googleUser, $email) {
                $user = User::where('google_id', $googleUser->getId())
                    ->orWhere('email', $email)
                    ->first();

                if (! $user) {
                    $user = User::create([
                        'name' => $googleUser->getName() ?: 'Cliente',
                        'email' => $email,
                        'email_verified_at' => now(),
                        // Não existe senha conhecida: apenas um segredo aleatório armazenado com hash.
                        'password' => Hash::make(Str::random(40)),
                        'role' => User::ROLE_CLIENT,
                        'google_id' => $googleUser->getId(),
                        'avatar_url' => $googleUser->getAvatar(),
                    ]);
                } else {
                    // Um administrador ou profissional existente nunca tem o perfil rebaixado.
                    $user->forceFill([
                        'google_id' => $googleUser->getId(),
                        'avatar_url' => $googleUser->getAvatar(),
                        'email_verified_at' => $user->email_verified_at ?? now(),
                    ])->save();
                }

                if ($user->hasRole(User::ROLE_CLIENT) && ! $user->client) {
                    Client::create([
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => '',
                        'active' => true,
                    ]);
                }

                return $user;
            });

            Auth::login($user, true);
            request()->session()->regenerate();

            return redirect()->route($user->homeRoute());
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')
                ->with('error', 'Não foi possível entrar com o Google. Tente novamente.');
        }
    }
}
