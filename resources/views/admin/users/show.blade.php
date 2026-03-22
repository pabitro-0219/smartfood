@extends('layouts.admin')

@section('title', $user->name)

@section('content')
<div style="display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start;">

    {{-- User Profile Card --}}
    <div class="admin-card">
        <div style="text-align:center;padding:24px 0 12px;">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,#ff6b35,#e53e3e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:32px;margin:0 auto 16px;">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <h3 style="font-size:18px;font-weight:700;color:#1e293b;">{{ $user->name }}</h3>
            <p style="color:#94a3b8;font-size:13px;margin-top:4px;">Customer since {{ $user->created_at->format('M Y') }}</p>
        </div>

        <div style="border-top:1px solid #f1f5f9;padding-top:20px;display:flex;flex-direction:column;gap:14px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;font-size:13px;">Email</span>
                <span style="font-weight:500;font-size:13px;">{{ $user->email }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;font-size:13px;">Phone</span>
                <span style="font-weight:500;">{{ $user->phone ?? '—' }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;font-size:13px;">Total Orders</span>
                <span style="font-weight:700;color:#ff6b35;">{{ $user->orders->count() }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;font-size:13px;">Total Spent</span>
                <span style="font-weight:700;color:#10b981;">৳{{ number_format($user->orders->sum('total')) }}</span>
            </div>
        </div>

        @if($user->address)
        <div style="background:#f8fafc;border-radius:10px;padding:14px;margin-top:20px;">
            <div style="font-size:12px;color:#94a3b8;margin-bottom:4px;">Default Address</div>
            <div style="font-size:13px;color:#475569;">{{ $user->address }}</div>
        </div>
        @endif

        <div style="margin-top:20px;">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline" style="width:100%;">← Back to Users</a>
        </div>
    </div>

    {{-- Order History --}}
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Order History</h3>
        </div>

        @forelse($user->orders()->latest()->get() as $order)
        <div style="border:1px solid #f1f5f9;border-radius:12px;padding:16px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;gap:16px;">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                    <strong style="color:#ff6b35;">{{ $order->order_number }}</strong>
                    {!! $order->statusBadge() !!}
                </div>
                <div style="font-size:13px;color:#94a3b8;">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                <div style="font-size:13px;color:#475569;margin-top:4px;">{{ $order->orderItems->count() }} item(s)</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:18px;font-weight:700;color:#1e293b;">৳{{ number_format($order->total) }}</div>
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline" style="margin-top:8px;">View</a>
            </div>
        </div>
        @empty
        <div style="text-align:center;color:#94a3b8;padding:48px;">
            This user has not placed any orders yet.
        </div>
        @endforelse
    </div>
</div>
@endsection
