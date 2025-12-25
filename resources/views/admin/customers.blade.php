@extends('layouts.app')

@section('title', 'Customer List')

@section('content')
    <div class="card">
        <h1 style="margin-bottom: 2rem; color: #667eea;">Registered Customers</h1>

        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">ID</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Name</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Email</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Credit Balance</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Purchases</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #667eea;">Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 1rem;">{{ $customer->id }}</td>
                        <td style="padding: 1rem;">{{ $customer->name }}</td>
                        <td style="padding: 1rem;">{{ $customer->email }}</td>
                        <td style="padding: 1rem;">
                            <span
                                style="color: #38ef7d; font-weight: bold;">${{ number_format((float) $customer->credit, 2) }}</span>
                        </td>
                        <td style="padding: 1rem;">{{ $customer->purchases_count }}</td>
                        <td style="padding: 1rem;">{{ $customer->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 2rem; text-align: center; color: #999;">
                            No customers registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection