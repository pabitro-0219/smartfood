@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div style="max-width:1100px;margin:0 auto;padding:48px 20px;">

    {{-- Page Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:16px;">
        <div>
            <h1 style="font-size:28px;font-weight:700;color:#1e293b;">My Dashboard</h1>
            <p style="color:#64748b;margin-top:4px;">Welcome back, {{ Auth::user()->name }}! 👋</p>
        </div>
        <a href="{{ route('menu') }}" style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:linear-gradient(135deg,#ff6b35,#e53e3e);color:white;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px;">
            🍔 Order More Food
        </a>
    </div>

    {{-- Stats Strip --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:36px;">
        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,0.06);display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;background:linear-gradient(135deg,#ff6b35,#e53e3e);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">📦</div>
            <div>
                <div style="font-size:24px;font-weight:700;color:#1e293b;">{{ $orders->total() }}</div>
                <div style="font-size:13px;color:#94a3b8;">Total Orders</div>
            </div>
        </div>
        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,0.06);display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;background:linear-gradient(135deg,#10b981,#059669);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">💰</div>
            <div>
                <div style="font-size:24px;font-weight:700;color:#1e293b;">৳{{ number_format(Auth::user()->orders()->sum('total')) }}</div>
                <div style="font-size:13px;color:#94a3b8;">Total Spent</div>
            </div>
        </div>
        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,0.06);display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;background:linear-gradient(135deg,#8b5cf6,#6d28d9);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">⏳</div>
            <div>
                <div style="font-size:24px;font-weight:700;color:#1e293b;">{{ Auth::user()->orders()->whereIn('status',['pending','confirmed','cooking','out_for_delivery'])->count() }}</div>
                <div style="font-size:13px;color:#94a3b8;">Active Orders</div>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:240px 1fr;gap:24px;align-items:start;">

        {{-- Sidebar --}}
        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
            <div style="display:flex;flex-direction:column;align-items:center;text-align:center;padding:20px 0;border-bottom:1px solid #f1f5f9;margin-bottom:16px;">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,#ff6b35,#e53e3e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:26px;margin-bottom:12px;">
                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                </div>
                <div style="font-weight:700;color:#1e293b;">{{ Auth::user()->name }}</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px;">{{ Auth::user()->email }}</div>
            </div>

            <nav style="display:flex;flex-direction:column;gap:4px;">
                <a href="{{ route('dashboard.index') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;background:#fef2ee;color:#ff6b35;">
                    📦 My Orders
                </a>
                <a href="{{ route('dashboard.profile') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:14px;color:#64748b;">
                    👤 Profile
                </a>
                <a href="{{ route('menu') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:14px;color:#64748b;">
                    🍔 Browse Menu
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;font-size:14px;color:#ef4444;background:none;border:none;cursor:pointer;width:100%;font-family:'Poppins',sans-serif;">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </div>

        {{-- Orders List --}}
        <div>
            <div style="background:white;border-radius:16px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
                <h2 style="font-size:18px;font-weight:700;color:#1e293b;margin-bottom:20px;">Order History</h2>

                @forelse($orders as $order)
                <div style="border:1px solid #f1f5f9;border-radius:14px;padding:20px;margin-bottom:16px;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,0.08)'" onmouseout="this.style.boxShadow=''">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px;">
                        <div>
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                <span style="font-weight:700;color:#ff6b35;font-size:15px;">{{ $order->order_number }}</span>
                                {!! $order->statusBadge() !!}
                            </div>
                            <div style="font-size:12px;color:#94a3b8;margin-top:4px;">
                                {{ $order->created_at->format('d F Y, h:i A') }}
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-size:20px;font-weight:700;color:#1e293b;">৳{{ number_format($order->total) }}</div>
                            <div style="font-size:12px;color:#94a3b8;">{{ $order->orderItems->count() }} item(s)</div>
                        </div>
                    </div>

                    {{-- Items Preview --}}
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
                        @foreach($order->orderItems->take(4) as $item)
                        <div style="display:flex;align-items:center;gap:6px;background:#f8fafc;padding:6px 12px;border-radius:20px;font-size:12px;color:#475569;">
                            <span>{{ $item->food_name }}</span>
                            <span style="color:#ff6b35;font-weight:700;">×{{ $item->quantity }}</span>
                        </div>
                        @endforeach
                        @if($order->orderItems->count() > 4)
                        <div style="background:#f8fafc;padding:6px 12px;border-radius:20px;font-size:12px;color:#94a3b8;">
                            +{{ $order->orderItems->count() - 4 }} more
                        </div>
                        @endif
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid #f8fafc;">
                        <div style="display:flex;align-items:center;gap:6px;font-size:13px;color:#64748b;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $order->delivery_city }}
                        </div>
                        <div style="display:flex;gap:8px;">
                            @if(in_array($order->status,['pending','confirmed','cooking','out_for_delivery']))
                            <span style="padding:6px 14px;background:#fef9ec;color:#d97706;border-radius:20px;font-size:12px;font-weight:600;">
                                🔄 In Progress
                            </span>
                            @endif
                            <span style="font-size:13px;color:#64748b;text-transform:capitalize;">{{ str_replace('_',' ',$order->payment_method) }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:60px 20px;">
                    <div style="font-size:64px;margin-bottom:16px;">🍽️</div>
                    <h3 style="font-size:18px;font-weight:600;color:#1e293b;margin-bottom:8px;">No orders yet!</h3>
                    <p style="color:#94a3b8;margin-bottom:24px;">You haven't placed any orders. Let's fix that!</p>
                    <a href="{{ route('menu') }}" style="display:inline-block;padding:12px 32px;background:linear-gradient(135deg,#ff6b35,#e53e3e);color:white;border-radius:10px;text-decoration:none;font-weight:600;">
                        Browse Menu
                    </a>
                </div>
                @endforelse

                {{-- Pagination --}}
                @if($orders->hasPages())
                <div style="margin-top:20px;">{{ $orders->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
