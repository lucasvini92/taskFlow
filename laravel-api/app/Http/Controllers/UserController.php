<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(UserService $users): JsonResponse
    {
        return response()->json($users->list());
    }

    public function update(Request $request, int $id, UserService $users): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'password' => ['sometimes', 'required', 'string', 'min:8'],
        ]);

        return response()->json($users->update($id, $data));
    }

    public function destroy(int $id, UserService $users): JsonResponse
    {
        $users->delete($id);

        return response()->json(null, 204);
    }
}
