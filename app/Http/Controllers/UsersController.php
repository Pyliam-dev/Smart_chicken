<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\Models\Users;

class UsersController extends Controller
{
    /**
     * Retrieve all users.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'users' => Users::all(),
        ]);
    }

    /**
     * Describe the API operation used to create a user.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'message' => 'Use POST /api/users to create a user.',
        ]);
    }

    /**
     * Validate and create a new user.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom_user' => ['required', 'string', 'max:128'],
            'prenom_user' => ['nullable', 'string', 'max:128'],
            'email_user' => ['required', 'email', 'max:50', 'unique:user,email_user'],
            'password_user' => ['required', 'string', 'min:8', 'max:255'],
            'sexe_user' => ['required', Rule::in(['M', 'F'])],
            'phone_user' => ['required', 'string', 'max:50', 'unique:user,phone_user'],
            'login_user' => ['required', 'string', 'max:50', 'unique:user,login_user'],
            'status_user' => ['nullable', Rule::in(['ACTIF', 'SUSPENDU'])],
        ]);

        // Hash the password before it is persisted.
        $validated['password_user'] = Hash::make($validated['password_user']);

        

        $user = Users::create($validated);

        return response()->json([
            'user' => $user,
        ], 201);
    }

    /**
     * Retrieve one user or return a 404 response if not found.
     */
    public function show(string $id): JsonResponse
    {
        $user = Users::findOrFail($id);

        return response()->json([
            'user' => $user,
        ]);
    }

    /**
     * Describe the API operation used to edit an existing user.
     */
    public function edit(string $id): JsonResponse
    {
        $user = Users::findOrFail($id);

        return response()->json([
            'message' => 'Use PUT or PATCH /api/users/{id} to update this user.',
            'user' => $user,
        ]);
    }

    /**
     * Validate and update the submitted user fields.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $user = Users::findOrFail($id);

        $validated = $request->validate([
            'nom_user' => ['sometimes', 'required', 'string', 'max:128'],
            'prenom_user' => ['sometimes', 'nullable', 'string', 'max:128'],
            'email_user' => [
                'sometimes',
                'required',
                'email',
                'max:50',
                Rule::unique('user', 'email_user')->ignore($user->getKey(), $user->getKeyName()),
            ],
            'password_user' => ['sometimes', 'required', 'string', 'min:8', 'max:255'],
            'sexe_user' => ['sometimes', 'required', Rule::in(['M', 'F'])],
            'phone_user' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('user', 'phone_user')->ignore($user->getKey(), $user->getKeyName()),
            ],
            'login_user' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('user', 'login_user')->ignore($user->getKey(), $user->getKeyName()),
            ],
            'status_user' => ['sometimes', 'required', Rule::in(['ACTIF', 'SUSPENDU'])],
        ]);

        // Only hash a password when the request includes a new one.
        if (isset($validated['password_user'])) {
            $validated['password_user'] = Hash::make($validated['password_user']);
        }

        $user->update($validated);

        return response()->json([
            'user' => $user->refresh(),
        ]);
    }

    /**
     * Delete a user .
     */
    public function destroy(string $id): JsonResponse
    {
        $user = Users::findOrFail($id);
        $user->delete();

        return response()->json(status: 204);
    }
}
