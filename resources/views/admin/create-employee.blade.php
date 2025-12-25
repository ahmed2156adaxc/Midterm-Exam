@extends('layouts.app')

@section('title', 'Create Employee')

@section('content')
    <div class="card" style="max-width: 600px; margin: 3rem auto;">
        <h2 style="margin-bottom: 1.5rem; color: #667eea;">Create Employee Account</h2>

        <form action="{{ route('admin.employees.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                @error('name')
                    <span style="color: #e74c3c; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                @error('email')
                    <span style="color: #e74c3c; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                <input type="password" name="password" id="password" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                @error('password')
                    <span style="color: #e74c3c; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Confirm
                    Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 0.75rem;">
                    Create Employee
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn"
                    style="flex: 1; padding: 0.75rem; text-align: center; background: #6c757d; color: white;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection