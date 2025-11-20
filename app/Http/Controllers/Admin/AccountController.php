<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAccountRequest;
use App\Http\Requests\Admin\UpdateAccountRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    /**
     * Display a listing of user accounts.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);

        return view('admin.accounts.index', compact('users'));
    }

    /**
     * Show the form for creating a new user account.
     */
    public function create()
    {
        return view('admin.accounts.create');
    }

    /**
     * Store a newly created user account.
     */
    public function store(StoreAccountRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'contact_number' => $validated['contact_number'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account created successfully for {$user->name}. Default password has been set.");
    }

    /**
     * Display the specified user account.
     */
    public function show(User $account)
    {
        $account->load(['parentLinks.patient', 'linkedPatients']);

        return view('admin.accounts.show', compact('account'));
    }

    /**
     * Show the form for editing the specified user account.
     */
    public function edit(User $account)
    {
        return view('admin.accounts.edit', compact('account'));
    }

    /**
     * Update the specified user account.
     */
    public function update(UpdateAccountRequest $request, User $account)
    {
        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'contact_number' => $validated['contact_number'] ?? null,
            'is_active' => $validated['is_active'] ?? $account->is_active,
        ];

        // Only update password if provided
        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $account->update($data);

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account updated successfully for {$account->name}.");
    }

    /**
     * Toggle account active status.
     */
    public function toggleStatus(User $account)
    {
        $account->update([
            'is_active' => ! $account->is_active,
        ]);

        $status = $account->is_active ? 'activated' : 'deactivated';

        return redirect()->back()
            ->with('success', "Account {$status} successfully.");
    }

    /**
     * Soft delete the specified user account.
     */
    public function destroy(User $account)
    {
        // Prevent deleting your own account
        if ($account->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }

        $account->delete();

        return redirect()->route('admin.accounts.index')
            ->with('success', 'Account deleted successfully.');
    }

    /**
     * Display trashed user accounts.
     */
    public function trashed()
    {
        $users = User::onlyTrashed()->latest('deleted_at')->paginate(15);

        return view('admin.accounts.trashed', compact('users'));
    }

    /**
     * Restore a soft-deleted user account.
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('admin.accounts.index')
            ->with('success', 'Account restored successfully.');
    }

    /**
     * Permanently delete a user account.
     */
    public function forceDestroy($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        // Prevent force deleting your own account
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot permanently delete your own account.');
        }

        $user->forceDelete();

        return redirect()->route('admin.accounts.trashed')
            ->with('success', 'Account permanently deleted.');
    }
}
