@extends('layouts.admin')

@section('title', 'Order #' . $order->order_number)

@section('content')
<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;">

    {{-- Left: Order Details --}}
    <div>
        {{-- Order Items --}}
        <div class="admin-card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Order #{{ $order->order_number }}</h3>
                    <p style="color:#94a3b8;font-size:13px;margin-top:2px;">{{ $order->created_at->format('d F Y, h:i A') }}</p>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    {!! $order->statusBadge() !!}
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline">← Back</a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    @if($item->food && $item->food->image)
                                    <img src="{{ asset('storage/'.$item->food->image) }}" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">
                                    @else
                                    <div style="width:48px;height:48px;border-radius:8px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:20px;">🍔</div>
                                    @endif
                                    <div>
                                        <div style="font-weight:600;">{{ $item->food_name }}</div>
                                        @if($item->food)
                                        <div style="font-size:12px;color:#94a3b8;">{{ $item->food->category->name ?? '' }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>৳{{ number_format($item->food_price) }}</td>
                            <td style="text-align:center;font-weight:600;">{{ $item->quantity }}</td>
                            <td><strong>৳{{ number_format($item->subtotal) }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals --}}
            <div style="padding:20px;background:#f8fafc;border-radius:12px;margin-top:16px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;color:#64748b;">
                    <span>Subtotal</span>
                    <span>৳{{ number_format($order->subtotal) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;color:#64748b;">
                    <span>Delivery Charge</span>
                    <span>৳{{ number_format($order->delivery_charge) }}</span>
                </div>
                @if($order->discount > 0)
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;color:#10b981;">
                    <span>Discount</span>
                    <span>-৳{{ number_format($order->discount) }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:700;color:#1e293b;padding-top:12px;border-top:2px solid #e2e8f0;">
                    <span>Total</span>
                    <span style="color:#ff6b35;">৳{{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Info --}}
        @if($order->payment)
        <div class="admin-card" style="margin-top:20px;">
            <div class="card-header">
                <h3 class="card-title">Payment Details</h3>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div style="background:#f8fafc;padding:16px;border-radius:10px;">
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:4px;">Method</div>
                    <div style="font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$order->payment->method) }}</div>
                </div>
                <div style="background:#f8fafc;padding:16px;border-radius:10px;">
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:4px;">Amount Paid</div>
                    <div style="font-weight:600;color:#10b981;">৳{{ number_format($order->payment->amount) }}</div>
                </div>
                <div style="background:#f8fafc;padding:16px;border-radius:10px;">
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:4px;">Status</div>
                    <span class="badge {{ $order->payment->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                        {{ ucfirst($order->payment->status) }}
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Right: Customer Info + Status Update --}}
    <div>
        {{-- Customer Info --}}
        <div class="admin-card">
            <div class="card-header">
                <h3 class="card-title">Customer Info</h3>
            </div>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;background:#fef2ee;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ff6b35" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;">Name</div>
                        <div style="font-weight:600;">{{ $order->customer_name }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;background:#fef2ee;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ff6b35" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.82a19.79 19.79 0 01-3.07-8.63A2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.18 6.18l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;">Phone</div>
                        <div style="font-weight:600;">{{ $order->customer_phone }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;background:#fef2ee;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ff6b35" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;">Email</div>
                        <div style="font-weight:600;font-size:13px;">{{ $order->customer_email }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:flex-start;gap:10px;">
                    <div style="width:36px;height:36px;background:#fef2ee;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ff6b35" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94a3b8;">Delivery Address</div>
                        <div style="font-weight:500;font-size:13px;line-height:1.5;">
                            {{ $order->delivery_city }}<br>{{ $order->delivery_address }}
                        </div>
                    </div>
                </div>
                @if($order->notes)
                <div style="background:#fef9ec;border:1px solid #fde68a;padding:12px;border-radius:8px;">
                    <div style="font-size:11px;color:#92400e;margin-bottom:4px;font-weight:600;">📝 Customer Notes</div>
                    <div style="font-size:13px;color:#78350f;">{{ $order->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Update Status --}}
        <div class="admin-card" style="margin-top:20px;">
            <div class="card-header">
                <h3 class="card-title">Update Status</h3>
            </div>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" id="statusForm">
                @csrf @method('PATCH')
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px;">
                    @foreach([
                        ['pending','⏳ Pending','#f59e0b'],
                        ['confirmed','✅ Confirmed','#3b82f6'],
                        ['cooking','👨‍🍳 Cooking','#8b5cf6'],
                        ['out_for_delivery','🛵 Out for Delivery','#06b6d4'],
                        ['delivered','📦 Delivered','#10b981'],
                        ['cancelled','❌ Cancelled','#ef4444'],
                    ] as [$val, $label, $color])
                    <label style="display:flex;align-items:center;gap:10px;padding:12px;border-radius:8px;cursor:pointer;border:2px solid {{ $order->status === $val ? $color : '#e2e8f0' }};background:{{ $order->status === $val ? $color.'15' : 'white' }};transition:all 0.2s;">
                        <input type="radio" name="status" value="{{ $val }}" {{ $order->status === $val ? 'checked' : '' }} style="accent-color:{{ $color }};" onchange="document.getElementById('statusForm').submit()">
                        <span style="font-size:14px;font-weight:{{ $order->status === $val ? '700' : '500' }};color:{{ $order->status === $val ? $color : '#475569' }};">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
