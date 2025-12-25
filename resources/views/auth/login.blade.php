@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div style="max-width: 450px; margin: 4rem auto; padding: 3rem; background: #ffffff; border-radius: 0; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); border: 2px solid #2563eb;">
        <h2 style="margin-bottom: 2rem; text-align: center; color: #2563eb; font-size: 2rem; font-weight: 600;">Login</h2>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; color: #1e40af; font-weight: 500;">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #3b82f6; border-radius: 0; background: #eff6ff; color: #1e293b; font-size: 1rem;">
                @error('email')
                    <span style="color: #dc2626; font-size: 0.875rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; color: #1e40af; font-weight: 500;">Password</label>
                <input type="password" name="password" id="password" required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #3b82f6; border-radius: 0; background: #eff6ff; color: #1e293b; font-size: 1rem;">
                @error('password')
                    <span style="color: #dc2626; font-size: 0.875rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="color: #1e40af; display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" name="remember" style="width: 18px; height: 18px;"> Remember me
                </label>
            </div>

            <button type="submit" style="width: 100%; padding: 0.875rem; margin-bottom: 1.5rem; background: #2563eb; color: #ffffff; border: none; border-radius: 0; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.3s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                Login
            </button>

            <p style="text-align: center; font-size: 0.9rem; color: #1e40af;">
                Don't have an account? <a href="{{ route('register') }}" style="color: #2563eb; text-decoration: underline; font-weight: 500;">Register</a>
            </p>
        </form>
    </div>
@endsection