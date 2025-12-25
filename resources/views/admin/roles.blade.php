@extends('layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 2rem; color: #667eea;">System Roles & Permissions</h1>

        @foreach($roles as $role)
            <div
                style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #667eea;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h2 style="color: #333;">{{ $role->name }}</h2>
                    <span
                        style="background: #667eea; color: white; padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.875rem;">
                        {{ $role->users_count }} users
                    </span>
                </div>

                <p style="color: #666; margin-bottom: 1rem;">{{ $role->description }}</p>

                <div style="background: white; padding: 1rem; border-radius: 5px;">
                    <strong style="color: #667eea;">Permissions:</strong>
                    <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                        @if($role->id == 1)
                            <li>Full system access</li>
                            <li>Manage all users (view, create, edit, delete)</li>
                            <li>Create employee accounts</li>
                            <li>Manage all products (create, edit, delete)</li>
                            <li>View all roles and permissions</li>
                            <li>View all customers and their data</li>
                        @elseif($role->id == 2)
                            <li>Manage products (create, edit, delete)</li>
                            <li>View customer list</li>
                            <li>Access product management interface</li>
                        @else
                            <li>Browse available products</li>
                            <li>Make purchases (with sufficient credit)</li>
                            <li>View own purchase history</li>
                            <li>View own profile and credit balance</li>
                        @endif
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
@endsection