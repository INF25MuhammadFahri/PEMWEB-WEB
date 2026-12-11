<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountManagerController extends Controller
{
    public function index(): View
    {
        return view('admin.accounts', [
            'users' => User::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'display_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['in:admin,manager,viewer'],
        ]);

        User::create([
            'username' => $validated['username'],
            'name' => $validated['display_name'],
            'display_name' => $validated['display_name'],
            'email' => $validated['email'] ?? "{$validated['username']}@agridata.local",
            'password' => Hash::make($validated['password']),
            'roles' => $validated['roles'],
        ]);

        return redirect()->route('account_manager.index')->with('success', "Akun {$validated['username']} berhasil dibuat.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:4'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['in:admin,manager,viewer'],
        ]);

        $data = [
            'name' => $validated['display_name'],
            'display_name' => $validated['display_name'],
            'roles' => $validated['roles'],
        ];

        if (! empty($validated['email'])) {
            $data['email'] = $validated['email'];
        }

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('account_manager.index')->with('success', "Akun {$user->username} berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('account_manager.index')->withErrors(['account' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $user->delete();

        return redirect()->route('account_manager.index')->with('success', "Akun {$user->username} berhasil dihapus.");
    }
}
