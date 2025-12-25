<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_customers' => User::where('role_id', Role::CUSTOMER)->count(),
            'total_employees' => User::where('role_id', Role::EMPLOYEE)->count(),
            'total_products' => \App\Models\Product::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Show all roles and permissions
     */
    public function showRoles()
    {
        $roles = Role::withCount('users')->get();
        return view('admin.roles', compact('roles'));
    }

    /**
     * Show all customers
     */
    public function showCustomers()
    {
        $customers = User::with('role')
            ->where('role_id', Role::CUSTOMER)
            ->withCount('purchases')
            ->get();

        return view('admin.customers', compact('customers'));
    }

    /**
     * Show employee creation form
     */
    public function createEmployeeForm()
    {
        return view('admin.create-employee');
    }

    /**
     * Create new employee account
     */
    public function createEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $employee = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => Role::EMPLOYEE,
            'credit' => 0, // Employees don't need credit
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Employee account created successfully!');
    }
}
