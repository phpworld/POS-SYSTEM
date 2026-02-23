<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class CashierController extends Controller
{
    public function index()
    {
        $cashiers = User::where('role', 'cashier')
            ->withCount('sales')
            ->latest()
            ->paginate(20);
        $settings = Setting::first();
        return view('admin.cashiers.index', compact('cashiers', 'settings'));
    }

    public function create()
    {
        $settings = Setting::first();
        return view('admin.cashiers.create', compact('settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'is_active' => 'boolean',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'cashier',
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'Cashier account created successfully.');
    }

    public function show(User $cashier)
    {
        $cashier->load('sales');
        return view('admin.cashiers.show', compact('cashier'));
    }

    public function edit(User $cashier)
    {
        $settings = Setting::first();
        return view('admin.cashiers.edit', compact('cashier', 'settings'));
    }

    public function update(Request $request, User $cashier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $cashier->id,
            'password' => 'nullable|string|min:6',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'] ?? true,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $cashier->update($updateData);

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'Cashier account updated successfully.');
    }

    public function destroy(User $cashier)
    {
        $cashier->delete();

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'Cashier account deleted successfully.');
    }
}
