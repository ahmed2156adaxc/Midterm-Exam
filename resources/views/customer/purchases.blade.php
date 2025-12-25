@extends('layouts.app')

@section('title', 'Purchase History')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 2rem; color: #667eea;">My Purchase History</h1>

        @forelse($purchases as $purchase)
            <div
                style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #667eea;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div>
                        <h3 style="color: #333; margin-bottom: 0.5rem;">{{ $purchase->product->name }}</h3>
                        <p style="color: #666; font-size: 0.875rem;">{{ $purchase->created_at->format('M d, Y - h:i A') }}</p>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-size: 1.5rem; font-weight: bold; color: #667eea;">
                            ${{ number_format($purchase->total_amount, 2) }}
                        </p>
                    </div>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; background: white; padding: 1rem; border-radius: 5px;">
                    <div>
                        <strong style="color: #666; font-size: 0.875rem;">Quantity</strong>
                        <p style="margin-top: 0.25rem; font-weight: bold;">{{ $purchase->quantity }}</p>
                    </div>
                    <div>
                        <strong style="color: #666; font-size: 0.875rem;">Price per Unit</strong>
                        <p style="margin-top: 0.25rem; font-weight: bold;">${{ number_format($purchase->price_at_purchase, 2) }}
                        </p>
                    </div>
                    <div>
                        <strong style="color: #666; font-size: 0.875rem;">Total</strong>
                        <p style="margin-top: 0.25rem; font-weight: bold; color: #667eea;">
                            ${{ number_format($purchase->total_amount, 2) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 3rem; color: #999;">
                <p style="font-size: 1.25rem; margin-bottom: 1rem;">No purchases yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    Start Shopping
                </a>
            </div>
        @endforelse
    </div>
@endsection