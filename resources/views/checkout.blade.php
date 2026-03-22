{{-- ============================================================ --}}
{{-- FILE: resources/views/checkout.blade.php                   --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', 'Checkout – SmartFood')

@push('styles')
<style>
.checkout-section { padding: 50px 0 80px; }
.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 30px;
    align-items: start;
}
.checkout-card {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: 0 2px 20px rgba(0,0,0,.06);
    padding: 32px;
    margin-bottom: 24px;
}
.checkout-card:last-child { margin-bottom: 0; }
.section-heading {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-heading i { color: var(--primary); }

/* Form elements */
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { margin-bottom: 18px; }
.form-group label {
    display: block;
    font-size: .85rem;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--dark);
}
.form-group label .req { color: var(--danger); margin-left: 2px; }
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--grey-light);
    border-radius: var(--radius-sm);
    font-family: Poppins, sans-serif;
    font-size: .9rem;
    outline: none;
    transition: var(--transition);
    background: var(--white);
}
.form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(255,107,53,.1); }
.form-control.is-invalid { border-color: var(--danger); }
.invalid-feedback { font-size: .78rem; color: var(--danger); margin-top: 4px; }
textarea.form-control { resize: vertical; min-height: 90px; }

/* Payment options */
.payment-options { display: flex; flex-direction: column; gap: 12px; }
.payment-option {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 20px;
    border: 2px solid var(--grey-light);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: var(--transition);
}
.payment-option:hover  { border-color: rgba(255,107,53,.3); }
.payment-option.active { border-color: var(--primary); background: rgba(255,107,53,.04); }
.payment-option input[type="radio"] { display: none; }
.payment-icon { font-size: 1.5rem; }
.payment-name { font-weight: 700; font-size: .9rem; }
.payment-desc { font-size: .78rem; color: var(--grey); margin-top: 2px; }

/* Order summary */
.order-summary-items { max-height: 280px; overflow-y: auto; margin-bottom: 20px; }
.order-item-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--grey-light);
}
.order-item-row:last-child { border-bottom: none; }
.order-item-img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; flex-shrink: 0; }
.order-item-name { flex: 1; font-size: .88rem; font-weight: 600; }
.order-item-qty  { font-size: .8rem; color: var(--grey); }
.order-item-price{ font-size: .9rem; font-weight: 700; color: var(--primary); }

@media (max-width: 900px) {
    .checkout-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="page-header" style="background:linear-gradient(135deg,#1A1A2E,#2D2D44);padding:50px 0;text-align:center;color:var(--white);">
    <h1 style="font-size:2rem;font-weight:800;">🔒 Checkout</h1>
    <p style="color:rgba(255,255,255,.7);">Complete your order securely</p>
</div>

<section class="checkout-section">
    <div class="container">
        <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
            @csrf
            <div class="checkout-grid">
                {{-- Left column --}}
                <div>
                    {{-- Delivery Info --}}
                    <div class="checkout-card">
                        <div class="section-heading">
                            <i class="fa-solid fa-location-dot"></i> Delivery Information
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name <span class="req">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" placeholder="Rahim Uddin">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label>Phone Number <span class="req">*</span></label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $user->phone) }}" placeholder="01XXXXXXXXX">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email <span class="req">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City <span class="req">*</span></label>
                                <select name="city" class="form-control @error('city') is-invalid @enderror">
                                    <option value="">Select city</option>
                                    @foreach(['Dhaka','Chittagong','Sylhet','Rajshahi','Khulna','Comilla','Gazipur','Narayanganj'] as $city)
                                        <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                                    @endforeach
                                </select>
                                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div></div>
                        </div>
                        <div class="form-group">
                            <label>Delivery Address <span class="req">*</span></label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                      placeholder="House number, Road, Area, District...">{{ old('address', $user->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label>Special Instructions (optional)</label>
                            <textarea name="notes" class="form-control"
                                      placeholder="Allergies, spice level, gate code...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Payment --}}
                    <div class="checkout-card">
                        <div class="section-heading">
                            <i class="fa-solid fa-credit-card"></i> Payment Method
                        </div>
                        <div class="payment-options" id="paymentOptions">
                            @php
                            $methods = [
                                ['id'=>'cash_on_delivery','icon'=>'💵','name'=>'Cash on Delivery','desc'=>'Pay when your order arrives'],
                                ['id'=>'bkash',           'icon'=>'📱','name'=>'bKash',            'desc'=>'Pay via bKash mobile banking'],
                                ['id'=>'nagad',           'icon'=>'📲','name'=>'Nagad',            'desc'=>'Pay via Nagad mobile banking'],
                                ['id'=>'card',            'icon'=>'💳','name'=>'Credit / Debit Card','desc'=>'Visa, Mastercard, Amex'],
                            ];
                            @endphp
                            @foreach($methods as $i => $m)
                            <label class="payment-option {{ $i === 0 ? 'active' : '' }}" for="pay_{{ $m['id'] }}"
                                   onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" id="pay_{{ $m['id'] }}"
                                       value="{{ $m['id'] }}" {{ $i === 0 ? 'checked' : '' }}>
                                <span class="payment-icon">{{ $m['icon'] }}</span>
                                <div>
                                    <div class="payment-name">{{ $m['name'] }}</div>
                                    <div class="payment-desc">{{ $m['desc'] }}</div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div>
                    <div class="checkout-card" style="position:sticky;top:90px;">
                        <div class="section-heading">
                            <i class="fa-solid fa-receipt"></i> Order Summary
                        </div>

                        {{-- Items list --}}
                        <div class="order-summary-items">
                            @foreach($cart as $item)
                            <div class="order-item-row">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="order-item-img"
                                     onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=100&q=60'">
                                <div style="flex:1;">
                                    <div class="order-item-name">{{ $item['name'] }}</div>
                                    <div class="order-item-qty">Qty: {{ $item['quantity'] }}</div>
                                </div>
                                <div class="order-item-price">৳{{ number_format($item['subtotal'], 0) }}</div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Totals --}}
                        <div style="padding-top:10px;">
                            <div class="summary-row" style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--grey);margin-bottom:10px;">
                                <span>Subtotal</span>
                                <span>৳{{ number_format($subtotal, 0) }}</span>
                            </div>
                            <div class="summary-row" style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--grey);margin-bottom:10px;">
                                <span>Delivery</span>
                                <span>৳{{ number_format($deliveryCharge, 0) }}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:1.15rem;font-weight:800;padding-top:14px;border-top:2px solid var(--grey-light);">
                                <span>Total</span>
                                <span style="color:var(--primary);">৳{{ number_format($total, 0) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:16px;margin-top:24px;font-size:1rem;">
                            <i class="fa-solid fa-check-circle"></i>
                            Place Order – ৳{{ number_format($total, 0) }}
                        </button>
                        <p style="text-align:center;font-size:.78rem;color:var(--grey);margin-top:12px;">
                            <i class="fa-solid fa-shield-halved" style="color:var(--success);"></i>
                            Secure checkout. Your data is protected.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
function selectPayment(el) {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
    el.classList.add('active');
    el.querySelector('input[type="radio"]').checked = true;
}
</script>
@endpush


{{-- ============================================================ --}}
{{-- FILE: resources/views/order-success.blade.php               --}}
{{-- ============================================================ --}}
