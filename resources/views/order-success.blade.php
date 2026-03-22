@extends('layouts.app')
@section('title', 'Order Placed! – SmartFood')

@section('content')
<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:60px 20px;background:var(--grey-light);">
    <div style="background:var(--white);border-radius:24px;box-shadow:0 20px 60px rgba(0,0,0,.1);padding:50px 40px;max-width:600px;width:100%;text-align:center;">
        {{-- Success animation --}}
        <div style="width:90px;height:90px;background:linear-gradient(135deg,var(--success),#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;animation:popIn .5s cubic-bezier(.175,.885,.32,1.275) both;">
            <i class="fa-solid fa-check" style="color:var(--white);font-size:2.4rem;"></i>
        </div>
        <style>@keyframes popIn{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}</style>

        <h1 style="font-size:1.8rem;font-weight:800;color:var(--dark);margin-bottom:8px;">
            Order Placed Successfully! 🎉
        </h1>
        <p style="color:var(--grey);margin-bottom:8px;">
            Thank you, <strong>{{ $order->customer_name }}</strong>! Your food is being prepared.
        </p>
        <div style="display:inline-block;background:rgba(255,107,53,.1);color:var(--primary);font-weight:700;padding:8px 20px;border-radius:50px;margin-bottom:32px;font-size:.9rem;">
            Order #{{ $order->order_number }}
        </div>

        {{-- Order items --}}
        <div style="background:var(--grey-light);border-radius:16px;padding:20px;margin-bottom:28px;text-align:left;">
            <div style="font-weight:700;font-size:.9rem;margin-bottom:14px;">Your Order:</div>
            @foreach($order->items as $item)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(0,0,0,.06);font-size:.88rem;">
                <span>{{ $item->food_name }} × {{ $item->quantity }}</span>
                <span style="font-weight:700;">৳{{ number_format($item->subtotal, 0) }}</span>
            </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;padding-top:12px;font-weight:800;font-size:1rem;">
                <span>Total Paid</span>
                <span style="color:var(--primary);">৳{{ number_format($order->total, 0) }}</span>
            </div>
        </div>

        {{-- ETA + Status --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:32px;">
            <div style="padding:16px;background:var(--grey-light);border-radius:12px;">
                <i class="fa-regular fa-clock" style="color:var(--primary);font-size:1.3rem;"></i>
                <div style="font-weight:700;margin-top:6px;">~35 Minutes</div>
                <div style="font-size:.78rem;color:var(--grey);">Estimated Delivery</div>
            </div>
            <div style="padding:16px;background:var(--grey-light);border-radius:12px;">
                <i class="fa-solid fa-location-dot" style="color:var(--primary);font-size:1.3rem;"></i>
                <div style="font-weight:700;margin-top:6px;">{{ Str::limit($order->delivery_address, 25) }}</div>
                <div style="font-size:.78rem;color:var(--grey);">Delivery Address</div>
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('dashboard.index') }}" class="btn btn-primary">
                <i class="fa-solid fa-gauge"></i> Track Order
            </a>
            <a href="{{ route('menu') }}" class="btn btn-outline">
                <i class="fa-solid fa-utensils"></i> Order More
            </a>
        </div>
    </div>
</div>
@endsection
