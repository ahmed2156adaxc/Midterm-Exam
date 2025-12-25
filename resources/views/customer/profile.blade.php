@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1 style="margin-bottom: 2rem; color: #667eea;">My Profile</h1>

        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
            <div style="margin-bottom: 1rem;">
                <strong style="color: #666;">Name:</strong>
                <p style="font-size: 1.25rem; margin-top: 0.5rem;">{{ $user->name }}</p>
            </div>

            <div style="margin-bottom: 1rem;">
                <strong style="color: #666;">Email:</strong>
                <p style="font-size: 1.25rem; margin-top: 0.5rem;">{{ $user->email }}</p>
            </div>

            <div style="margin-bottom: 1rem;">
                <strong style="color: #666;">Role:</strong>
                <p style="margin-top: 0.5rem;">
                    <span
                        style="background: #667eea; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: bold;">
                        {{ $user->role->name }}
                    </span>
                </p>
            </div>

            <div>
                <strong style="color: #666;">Credit Balance:</strong>
                <p style="margin-top: 0.5rem;">
                    <span
                        style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 0.75rem 1.5rem; border-radius: 25px; font-size: 1.5rem; font-weight: bold; display: inline-block;">
                        💰 ${{ number_format((float) $user->credit, 2) }}
                    </span>
                </p>
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('products.index') }}" class="btn btn-primary" style="flex: 1; text-align: center;">
                Browse Products
            </a>
            <a href="{{ route('purchases.history') }}" class="btn btn-primary" style="flex: 1; text-align: center;">
                Purchase History
            </a>
        </div>
    </div>
@endsection