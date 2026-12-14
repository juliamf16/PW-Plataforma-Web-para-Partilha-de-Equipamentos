<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return response()->json(User::orderBy('name')->get());
    }

    // POST /api/users
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:45',
            'email' => 'required|email|max:45|unique:users',
            'password' => 'required|string|min:8',
            'age' => 'nullable|integer|min:1|max:120',
            'type' => 'required|in:Client,Admin',
        ]);

        return response()->json(User::create($validated), 201);
    }

    // GET /api/users/{user}
    public function show(User $user)
    {
        return response()->json($user);
    }

    // PUT/PATCH /api/users/{user}
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:45',
            'email' => ['sometimes', 'email', 'max:45', Rule::unique('users')->ignore($user)],
            'password' => 'sometimes|string|min:8',
            'age' => 'sometimes|nullable|integer|min:1|max:120',
            'type' => 'sometimes|in:Client,Admin',
        ]);

        $user->update($validated);

        return response()->json($user);
    }

    // DELETE /api/users/{user}
    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return response()->json(['message' => 'Não pode apagar a sua própria conta.'], 403);
        }

        if ($user->reservations()->exists()) {
            return response()->json(['message' => 'Não é possível apagar um utilizador com reservas.'], 409);
        }

        $user->delete();

        return response()->json(null, 204);
    }
}
