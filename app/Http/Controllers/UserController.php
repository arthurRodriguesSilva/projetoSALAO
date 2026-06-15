<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\Client;
use App\Models\Professional;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['client', 'professional'])->orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', $this->formData());
    }

    public function store(StoreUserRequest $request)
    {
        $this->persist(new User, $request->validated());

        return redirect()->route('users.index')->with('success', 'Usuário criado com sucesso.');
    }

    public function edit(User $user)
    {
        return view('users.form', $this->formData($user));
    }

    public function update(StoreUserRequest $request, User $user)
    {
        $this->persist($user, $request->validated());

        return redirect()->route('users.index')->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'Você não pode excluir o próprio usuário.');
        }

        $user->delete();

        return back()->with('success', 'Usuário excluído.');
    }

    private function persist(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data) {
            $existingProfessionalId = $user->professional?->id;
            $existingClientId = $user->client?->id;

            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
            ]);

            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();

            Professional::where('user_id', $user->id)->update(['user_id' => null]);
            Client::where('user_id', $user->id)->update(['user_id' => null]);

            if ($user->hasRole(User::ROLE_PROFESSIONAL)) {
                $professionalId = $data['professional_id'] ?? $existingProfessionalId;

                if (! $professionalId) {
                    throw ValidationException::withMessages([
                        'professional_id' => 'Selecione o profissional vinculado a este usuário.',
                    ]);
                }

                $professional = Professional::findOrFail($professionalId);

                if ($professional->user_id && $professional->user_id !== $user->id) {
                    throw ValidationException::withMessages([
                        'professional_id' => 'Esse profissional já possui outro usuário.',
                    ]);
                }

                $professional->update(['user_id' => $user->id]);
            }

            if ($user->hasRole(User::ROLE_CLIENT)) {
                $clientId = $data['client_id'] ?? $existingClientId;

                if ($clientId) {
                    $client = Client::findOrFail($clientId);

                    if ($client->user_id && $client->user_id !== $user->id) {
                        throw ValidationException::withMessages([
                            'client_id' => 'Esse cliente já possui outro usuário.',
                        ]);
                    }

                    $client->update(['user_id' => $user->id]);
                } else {
                    Client::create([
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => '',
                        'active' => true,
                    ]);
                }
            }
        });
    }

    private function formData(?User $user = null): array
    {
        return [
            'user' => $user,
            'roles' => User::ROLES,
            'professionals' => Professional::where(function ($query) use ($user) {
                $query->whereNull('user_id');

                if ($user?->professional) {
                    $query->orWhereKey($user->professional->id);
                }
            })->orderBy('name')->get(),
            'clients' => Client::where(function ($query) use ($user) {
                $query->whereNull('user_id');

                if ($user?->client) {
                    $query->orWhereKey($user->client->id);
                }
            })->orderBy('name')->get(),
        ];
    }
}
