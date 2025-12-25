@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="color: #667eea;">Product Management</h1>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Add New Product</a>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">ID</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Name</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Price</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Quantity</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 1rem;">{{ $product->id }}</td>
                        <td style="padding: 1rem;">
                            <strong>{{ $product->name }}</strong><br>
                            <small style="color: #666;">{{ Str::limit($product->description, 50) }}</small>
                        </td>
                        <td style="padding: 1rem;">${{ number_format($product->price, 2) }}</td>
                        <td style="padding: 1rem;">
                            <span style="color: {{ $product->quantity > 0 ? '#38ef7d' : '#e74c3c' }}; font-weight: bold;">
                                {{ $product->quantity }}
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary"
                                    style="padding: 0.5rem 1rem;">
                                    Edit
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; color: #999;">
                            No products found. Create your first product!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection