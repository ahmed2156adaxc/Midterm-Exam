@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 style="color: white; margin-bottom: 2rem; text-align: center;">Admin Dashboard</h1>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <h3 style="color: #667eea; margin-bottom: 0.5rem;">Total Users</h3>
            <p style="font-size: 2.5rem; font-weight: bold;">{{ $stats['total_users'] }}</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="color: #667eea; margin-bottom: 0.5rem;">Customers</h3>
            <p style="font-size: 2.5rem; font-weight: bold;">{{ $stats['total_customers'] }}</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="color: #667eea; margin-bottom: 0.5rem;">Employees</h3>
            <p style="font-size: 2.5rem; font-weight: bold;">{{ $stats['total_employees'] }}</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="color: #667eea; margin-bottom: 0.5rem;">Products</h3>
            <p style="font-size: 2.5rem; font-weight: bold;">{{ $stats['total_products'] }}</p>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 1.5rem;">Quick Actions</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Create Employee</a>
            <a href="{{ route('admin.customers') }}" class="btn btn-primary">View Customers</a>
            <a href="{{ route('admin.roles') }}" class="btn btn-primary">View Roles & Permissions</a>
            <a href="{{ route('products.manage') }}" class="btn btn-primary">Manage Products</a>
        </div>
    </div>
@endsection