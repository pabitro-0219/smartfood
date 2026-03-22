{{-- ============================================================ --}}
{{-- FILE: resources/views/cart.blade.php                       --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', 'Your Cart – SmartFood')

@push('styles')
<style>
.cart-section { padding: 50px 0 80px; }
.cart-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 30px;
    align-items: start;
}
.cart-items-panel {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: 0 2px 20px rgba(0,0,0,.06);
    overflow: hidden;
}
.cart-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--grey-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.cart-header h2 { font-size: 1.1rem; font-weight: 700; }
/* Cart item row */
.cart-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px 24px;
    border-bottom: 1px solid var(--grey-light);
    transition: var(--transition);
}
.cart-item:last-child { border-bottom: none; }
.cart-item:hover { background: rgba(255,107,53,.02); }
.cart-item-img {
    width: 80px; height: 80px;
    border-radius: 12px;
    object-fit: cover;
    flex-shrink: 0;
}
.cart-item-info { flex: 1; }
.cart-item-name { font-size: .95rem; font-weight: 700; margin-bottom: 4px; }
.cart-item-price { font-size: .88rem; color: var(--primary); font-weight: 600; }
.cart-item-qty {
    display: flex;
    align-items: center;
    gap: 0;
    border: 2px solid var(--grey-light);
    border-radius: 50px;
    overflow: hidden;
}
.qty-btn-sm {
    width: 34px; height: 34px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: .85rem;
    color: var(--dark);
    transition: var(--transition);
    display: flex; align-items: center; justify-content: center;
}
.qty-btn-sm:hover { background: var(--primary); color: var(--white); }
.qty-display {
    width: 36px;
    text-align: center;
    font-weight: 700;
    font-size: .9rem;
}
.cart-item-subtotal {
    font-size: 1rem;
    font-weight: 800;
    color: var(--dark);
    min-width: 70px;
    text-align: right;
}
.remove-btn {
    background: none;
    border: none;
    color: var(--grey);
    cursor: pointer;
    padding: 6px;
    border-radius: 6px;
    transition: var(--transition);
    font-size: .9rem;
}
.remove-btn:hover { color: var(--danger); background: rgba(239,68,68,.08); }
/* Summary panel */
.summary-panel {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: 0 2px 20px rgba(0,0,0,.06);
    padding: 28px;
    position: sticky;
    top: 90px;
}
.summary-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 24px; }
.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .9rem;
    margin-bottom: 14px;
    color: var(--grey);
}
.summary-row.total {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--dark);
    padding-top: 14px;
    border-top: 2px solid var(--grey-light);
    margin-top: 14px;
}
.summary-row.total span:last-child { color: var(--primary); }
/* Promo field */
.promo-field {
    display: flex;
    gap: 8px;
    margin: 20px 0;
}
.promo-input {
    flex: 1;
    padding: 10px 14px;
    border: 2px solid var(--grey-light);
    border-radius: 50px;
    font-family: Poppins;
    font-size: .85rem;
    outline: none;
}
.promo-input:focus { border-color: var(--primary); }
/* Empty cart */
.empty-cart {
    padding: 80px 24px;
    text-align: center;
    color: var(--grey);
}
.empty-cart .icon { font-size: 5rem; margin-bottom: 20px; display: block; }

@media (max-width: 900px) { .cart-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="page-header" style="background:linear-gradient(135deg,#1A1A2E,#2D2D44);padding:50px 0;text-align:center;color:var(--white);">
    <h1 style="font-size:2rem;font-weight:800;">🛒 Your Cart</h1>
    <p style="color:rgba(255,255,255,.7);">
        @if(count($cart) > 0)
            {{ collect($cart)->sum('quantity') }} items in your cart
        @else
            Your cart is empty
        @endif
    </p>
</div>

<section class="cart-section">
    <div class="container">
        @if(count($cart) > 0)
        <div class="cart-grid">
            {{-- Left: Items --}}
            <div class="cart-items-panel">
                <div class="cart-header">
                    <h2>Cart Items</h2>
                    <span style="font-size:.85rem;color:var(--grey);">{{ collect($cart)->sum('quantity') }} items</span>
                </div>
                <div id="cartItemsList">
                    @foreach($cart as $foodId => $item)
                    <div class="cart-item" id="cart-item-{{ $foodId }}" data-food-id="{{ $foodId }}">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="cart-item-img"
                             onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=100&q=60'">
                        <div class="cart-item-info">
                            <div class="cart-item-name">{{ $item['name'] }}</div>
                            <div class="cart-item-price">৳{{ number_format($item['price'], 0) }} each</div>
                        </div>
                        {{-- Qty control --}}
                        <div class="cart-item-qty">
                            <button class="qty-btn-sm" onclick="updateQty({{ $foodId }}, -1)">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <span class="qty-display" id="qty-{{ $foodId }}">{{ $item['quantity'] }}</span>
                            <button class="qty-btn-sm" onclick="updateQty({{ $foodId }}, 1)">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                        {{-- Subtotal --}}
                        <div class="cart-item-subtotal" id="sub-{{ $foodId }}">
                            ৳{{ number_format($item['subtotal'], 0) }}
                        </div>
                        {{-- Remove --}}
                        <button class="remove-btn" onclick="removeItem({{ $foodId }})" title="Remove">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Summary --}}
            <div class="summary-panel">
                <div class="summary-title">Order Summary</div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="summarySubtotal">৳{{ number_format($total, 0) }}</span>
                </div>
                <div class="summary-row">
                    <span>Delivery Charge</span>
                    <span>৳{{ number_format($deliveryCharge, 0) }}</span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <span style="color:var(--success);">-৳0</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="summaryTotal">৳{{ number_format($grandTotal, 0) }}</span>
                </div>

                {{-- Promo code --}}
                <div class="promo-field">
                    <input type="text" class="promo-input" placeholder="Promo code (SMART20)">
                    <button class="btn btn-outline btn-sm">Apply</button>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn btn-primary" style="width:100%;justify-content:center;padding:16px;">
                    <i class="fa-solid fa-lock"></i>
                    Proceed to Checkout
                </a>
                <a href="{{ route('menu') }}" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:10px;">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>

                {{-- Trust badges --}}
                <div style="display:flex;justify-content:center;gap:16px;margin-top:20px;padding-top:20px;border-top:1px solid var(--grey-light);">
                    <div style="text-align:center;font-size:.72rem;color:var(--grey);">
                        <i class="fa-solid fa-shield-halved" style="font-size:1.2rem;color:var(--success);display:block;margin-bottom:4px;"></i>
                        Secure
                    </div>
                    <div style="text-align:center;font-size:.72rem;color:var(--grey);">
                        <i class="fa-solid fa-truck" style="font-size:1.2rem;color:var(--primary);display:block;margin-bottom:4px;"></i>
                        Fast Delivery
                    </div>
                    <div style="text-align:center;font-size:.72rem;color:var(--grey);">
                        <i class="fa-solid fa-rotate-left" style="font-size:1.2rem;color:var(--info);display:block;margin-bottom:4px;"></i>
                        Easy Return
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="empty-cart">
            <span class="icon">🛒</span>
            <h2 style="font-size:1.5rem;font-weight:700;color:var(--dark);margin-bottom:12px;">Your cart is empty!</h2>
            <p style="margin-bottom:28px;">Looks like you haven't added anything yet. Start exploring our menu!</p>
            <a href="{{ route('menu') }}" class="btn btn-primary btn-lg">
                <i class="fa-solid fa-utensils"></i> Browse Menu
            </a>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// Update quantity via AJAX
function updateQty(foodId, delta) {
    const qtyEl  = document.getElementById('qty-' + foodId);
    let newQty = parseInt(qtyEl.textContent) + delta;
    if (newQty < 0) return;

    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({ food_id: foodId, quantity: newQty }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (newQty === 0) {
                // Remove the row
                document.getElementById('cart-item-' + foodId)?.remove();
            } else {
                qtyEl.textContent = newQty;
                document.getElementById('sub-' + foodId).textContent = '৳' + data.subtotal;
            }
            document.getElementById('summarySubtotal').textContent = '৳' + data.total;
            document.getElementById('summaryTotal').textContent = '৳' + data.grandTotal;
            document.getElementById('cartCount').textContent = data.cartCount;
            if (data.isEmpty) location.reload();
        }
    });
}

// Remove item via AJAX
function removeItem(foodId) {
    if (!confirm('Remove this item from cart?')) return;
    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({ food_id: foodId }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById('cart-item-' + foodId);
            row.style.opacity = '0';
            row.style.transform = 'translateX(20px)';
            row.style.transition = 'all .3s ease';
            setTimeout(() => {
                row.remove();
                document.getElementById('summarySubtotal').textContent = '৳' + data.total;
                document.getElementById('summaryTotal').textContent = '৳' + data.grandTotal;
                document.getElementById('cartCount').textContent = data.cartCount;
                if (data.isEmpty) location.reload();
            }, 300);
        }
    });
}
</script>
@endpush
