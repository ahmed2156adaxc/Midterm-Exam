@extends('layouts.app')

@section('title', 'Available Products')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 2rem; color: #667eea;">Available Products</h1>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            @forelse($products as $product)
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="color: #333; margin-bottom: 0.5rem;">{{ $product->name }}</h3>
                    <p style="color: #666; margin-bottom: 1rem; min-height: 3rem;">
                        {{ $product->description ?? 'No description available' }}</p>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span style="font-size: 1.5rem; font-weight: bold; color: #667eea;">
                            ${{ number_format($product->price, 2) }}
                        </span>
                        <span
                            style="background: #38ef7d; color: white; padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.875rem;">
                            {{ $product->quantity }} in stock
                        </span>
                    </div>

                    <form action="{{ route('purchase.process', $product->id) }}" method="POST">
                        @csrf
                        <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}"
                                style="width: 80px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                            <button type="submit" class="btn btn-primary" style="flex: 1;">
                                Buy Now
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #999;">
                    <p style="font-size: 1.25rem;">No products available at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection