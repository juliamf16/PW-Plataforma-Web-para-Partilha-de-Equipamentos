<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const TYPES = ['Client', 'Admin'];

    // GET /admin/users
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    // GET /admin/users/create
    public function create()
    {
        return view('admin.users.form', [
            'user' => new User(),
            'tipos' => self::TYPES,
        ]);
    }

    // POST /admin/users
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'age' => 'nullable|integer|min:1|max:120',
            'type' => ['required', Rule::in(self::TYPES)],
        ]);

        User::create($data); // a password é encriptada pelo cast "hashed" do model

        return redirect()->route('admin.users.index')->with('msg', 'Utilizador criado com sucesso.');
    }

    // GET /admin/users/{user}/edit
    public function edit(User $user)
    {
        return view('admin.users.form', [
            'user' => $user,
            'tipos' => self::TYPES,
        ]);
    }

    // PUT /admin/users/{user}
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'age' => 'nullable|integer|min:1|max:120',
            'type' => ['required', Rule::in(self::TYPES)],
        ]);

        // O admin não pode retirar o próprio perfil de administrador
        if ($user->is($request->user()) && $data['type'] !== 'Admin') {
            return back()->withInput()->withErrors(['type' => 'Não pode retirar o seu próprio perfil de administrador.']);
        }

        // Password vazia = manter a atual
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('msg', 'Utilizador atualizado.');
    }

    // DELETE /admin/users/{user}
    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['delete' => 'Não pode apagar a sua própria conta.']);
        }

        if ($user->reservations()->exists()) {
            return back()->withErrors(['delete' => 'Não é possível apagar um utilizador com reservas.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('msg', 'Utilizador apagado.');
    }
}
