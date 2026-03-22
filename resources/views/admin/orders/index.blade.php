@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3 class="card-title">All Orders</h3>
        <span style="color:#64748b;font-size:14px;">{{ $orders->total() }} total orders</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Status Filter Tabs --}}
    <div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;">
        @foreach([
            [null,'All Orders'],
            ['pending','⏳ Pending'],
            ['confirmed','✅ Confirmed'],
            ['cooking','👨‍🍳 Cooking'],
            ['out_for_delivery','🛵 Out for Delivery'],
            ['delivered','📦 Delivered'],
            ['cancelled','❌ Cancelled'],
        ] as [$status, $label])
        <a href="{{ route('admin.orders.index', $status ? ['status' => $status] : []) }}"
            style="padding:8px 16px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.2s;
                {{ request('status') == $status ? 'background:#ff6b35;color:white;' : 'background:#f1f5f9;color:#64748b;' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong style="color:#ff6b35;">{{ $order->order_number }}</strong></td>
                    <td>
                        <div style="font-weight:600;">{{ $order->customer_name }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $order->customer_email }}</div>
                    </td>
                    <td style="font-size:13px;">{{ $order->customer_phone }}</td>
                    <td style="text-align:center;">{{ $order->order_items_count }}</td>
                    <td><strong>৳{{ number_format($order->total) }}</strong></td>
                    <td>
                        <span style="font-size:13px;text-transform:capitalize;">{{ str_replace('_',' ',$order->payment_method) }}</span>
                    </td>
                    <td>{!! $order->statusBadge() !!}</td>
                    <td style="font-size:12px;color:#64748b;">
                        {{ $order->created_at->format('d M Y') }}<br>
                        {{ $order->created_at->format('h:i A') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;color:#94a3b8;padding:48px;">
                        No orders found for this filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $orders->links() }}
    </div>
</div>
@endsection
