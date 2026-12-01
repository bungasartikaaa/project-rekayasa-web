<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        return $this->getData();
    }

    public function getData()
    {
        $admins = User::query()->where('role', 'admin')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data admin berhasil diambil.',
            'data' => $admins,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ]);

        $admin = User::create([
            ...$validated,
            'role' => 'admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil dibuat.',
            'data' => $admin,
        ], 201);
    }

    public function show(string $id)
    {
        $admin = User::query()
            ->where('role', 'admin')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Data admin berhasil diambil.',
            'data' => $admin,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $admin = User::query()
            ->where('role', 'admin')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $admin->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil diperbarui.',
            'data' => $admin,
        ]);
    }

    public function destroy(string $id)
    {
        $admin = User::query()
            ->where('role', 'admin')
            ->findOrFail($id);

        $admin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin berhasil dihapus.',
        ]);
    }
}
