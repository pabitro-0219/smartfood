@extends('layouts.app')
@section('title', $food->name . ' – SmartFood')

@push('styles')
<style>
.detail-section { padding: 60px 0 80px; }
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: start;
}
/* Left: Image */
.detail-img-wrap {
    position: sticky;
    top: 90px;
}
.detail-img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,.15);
}
.detail-img-thumbs {
    display: flex;
    gap: 10px;
    margin-top: 14px;
}
.thumb {
    width: 72px; height: 72px;
    border-radius: 12px;
    object-fit: cover;
    cursor: pointer;
    border: 3px solid transparent;
    transition: var(--transition);
}
.thumb.active, .thumb:hover { border-color: var(--primary); }

/* Right: Info */
.detail-cat-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,107,53,.1);
    color: var(--primary);
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    padding: 6px 14px;
    border-radius: 50px;
    margin-bottom: 14px;
}
.detail-title {
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 14px;
}
.detail-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.detail-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .87rem;
    color: var(--grey);
}
.detail-meta-item i { color: var(--primary); }
.detail-desc {
    font-size: .95rem;
    color: var(--grey);
    line-height: 1.9;
    margin-bottom: 28px;
    padding-bottom: 28px;
    border-bottom: 1px solid var(--grey-light);
}
/* Tags */
.detail-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px; }
.detail-tag {
    padding: 6px 14px;
    border-radius: 50px;
    background: var(--grey-light);
    font-size: .78rem;
    font-weight: 600;
}
/* Price */
.detail-price-row {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: 28px;
}
.detail-price {
    font-size: 2rem;
    font-weight: 900;
    color: var(--primary);
}
.detail-price-old {
    font-size: 1.1rem;
    color: var(--grey);
    text-decoration: line-through;
}
.detail-discount-badge {
    background: rgba(239,68,68,.1);
    color: var(--danger);
    font-size: .8rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 50px;
}
/* Quantity */
.qty-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 28px;
}
.qty-label { font-weight: 600; font-size: .9rem; }
.qty-control {
    display: flex;
    align-items: center;
    gap: 0;
    border: 2px solid var(--grey-light);
    border-radius: 50px;
    overflow: hidden;
}
.qty-btn {
    width: 44px; height: 44px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    color: var(--dark);
    transition: var(--transition);
    display: flex; align-items: center; justify-content: center;
}
.qty-btn:hover { background: var(--grey-light); color: var(--primary); }
.qty-input {
    width: 50px;
    text-align: center;
    border: none;
    outline: none;
    font-family: Poppins, sans-serif;
    font-size: 1rem;
    font-weight: 700;
}
/* Actions */
.detail-actions { display: flex; gap: 12px; flex-wrap: wrap; }
.btn-add-cart {
    flex: 1;
    min-width: 200px;
    justify-content: center;
    padding: 16px 28px;
    font-size: 1rem;
}

/* Nutrition facts */
.nutrition-card {
    background: var(--grey-light);
    border-radius: var(--radius);
    padding: 24px;
    margin-top: 28px;
}
.nutrition-title { font-weight: 700; font-size: .9rem; margin-bottom: 14px; }
.nutrition-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; }
.nutrition-item {
    background: var(--white);
    border-radius: 10px;
    padding: 12px;
    text-align: center;
}
.nutrition-val  { font-size: 1.1rem; font-weight: 800; color: var(--primary); }
.nutrition-label{ font-size: .72rem; color: var(--grey); margin-top: 2px; }

/* Related */
.related-section { padding: 0 0 80px; }
.related-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 24px; margin-top: 30px; }

@media (max-width: 900px) {
    .detail-grid { grid-template-columns: 1fr; }
    .detail-img-wrap { position: static; }
    .related-grid { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 480px) {
    .related-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
{{-- Breadcrumb --}}
<div style="background:var(--grey-light);padding:14px 0;">
    <div class="container">
        <nav style="font-size:.84rem;color:var(--grey);">
            <a href="{{ route('home') }}" style="color:var(--primary);">Home</a>
            <span style="margin:0 8px;">/</span>
            <a href="{{ route('menu') }}" style="color:var(--primary);">Menu</a>
            <span style="margin:0 8px;">/</span>
            <a href="{{ route('menu',['category'=>$food->category->slug]) }}" style="color:var(--primary);">{{ $food->category->name }}</a>
            <span style="margin:0 8px;">/</span>
            <span>{{ $food->name }}</span>
        </nav>
    </div>
</div>

<section class="detail-section">
    <div class="container">
        <div class="detail-grid">
            {{-- Left: Image --}}
            <div class="detail-img-wrap">
                <img id="mainImg"
                     src="{{ $food->imageUrl() }}"
                     alt="{{ $food->name }}"
                     class="detail-img"
                     onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80'">
            </div>

            {{-- Right: Details --}}
            <div class="detail-info">
                <div class="detail-cat-tag">
                    {{ $food->category->icon ?? '🍽️' }} {{ $food->category->name }}
                </div>

                <h1 class="detail-title">{{ $food->name }}</h1>

                <div class="detail-meta">
                    <div class="detail-meta-item">
                        <div class="stars">
                            @for($i=1;$i<=5;$i++)
                                <i class="fa-{{ $i<=floor($food->rating)?'solid':($i-$food->rating<1?'solid fa-star-half-stroke':'regular') }} fa-star"></i>
                            @endfor
                        </div>
                        <strong>{{ $food->rating }}</strong>
                        <span>({{ $food->rating_count }} reviews)</span>
                    </div>
                    @if($food->prep_time)
                    <div class="detail-meta-item">
                        <i class="fa-regular fa-clock"></i>
                        {{ $food->prep_time }} min prep time
                    </div>
                    @endif
                    @if($food->is_veg)
                    <div class="detail-meta-item">
                        <i class="fa-solid fa-leaf" style="color:var(--success);"></i>
                        Vegetarian
                    </div>
                    @endif
                </div>

                @if($food->description)
                <p class="detail-desc">{{ $food->description }}</p>
                @endif

                {{-- Tags --}}
                <div class="detail-tags">
                    @if($food->is_featured)  <span class="detail-tag">⭐ Featured</span>  @endif
                    @if($food->is_popular)   <span class="detail-tag">🔥 Popular</span>   @endif
                    @if($food->is_veg)       <span class="detail-tag">🌿 Veg</span>        @endif
                    @if($food->calories)     <span class="detail-tag">🔥 {{ $food->calories }} Cal</span> @endif
                </div>

                {{-- Price --}}
                <div class="detail-price-row">
                    <span class="detail-price">৳{{ number_format($food->effectivePrice(), 0) }}</span>
                    @if($food->isOnSale())
                        <span class="detail-price-old">৳{{ number_format($food->price, 0) }}</span>
                        <span class="detail-discount-badge">{{ $food->discountPercent() }}% OFF</span>
                    @endif
                </div>

                {{-- Quantity --}}
                <div class="qty-row">
                    <span class="qty-label">Quantity:</span>
                    <div class="qty-control">
                        <button class="qty-btn" onclick="changeQty(-1)">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <input type="number" class="qty-input" id="qtyInput" value="1" min="1" max="20">
                        <button class="qty-btn" onclick="changeQty(1)">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="detail-actions">
                    <button class="btn btn-primary btn-add-cart"
                            id="addCartBtn"
                            data-food-id="{{ $food->id }}"
                            onclick="addToCartWithQty()">
                        <i class="fa-solid fa-bag-shopping"></i>
                        Add to Cart
                    </button>
                    <a href="{{ route('checkout.index') }}" class="btn btn-dark btn-lg">
                        <i class="fa-solid fa-bolt"></i>
                        Buy Now
                    </a>
                </div>

                {{-- Nutrition (if calories available) --}}
                @if($food->calories)
                <div class="nutrition-card">
                    <div class="nutrition-title">📊 Nutrition Facts (per serving)</div>
                    <div class="nutrition-grid">
                        <div class="nutrition-item">
                            <div class="nutrition-val">{{ $food->calories }}</div>
                            <div class="nutrition-label">Calories</div>
                        </div>
                        <div class="nutrition-item">
                            <div class="nutrition-val">~{{ round($food->calories * 0.15) }}g</div>
                            <div class="nutrition-label">Protein</div>
                        </div>
                        <div class="nutrition-item">
                            <div class="nutrition-val">~{{ round($food->calories * 0.12) }}g</div>
                            <div class="nutrition-label">Fat</div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Delivery info --}}
                <div style="display:flex;gap:16px;margin-top:20px;flex-wrap:wrap;">
                    <div style="display:flex;align-items:center;gap:8px;font-size:.85rem;color:var(--grey);">
                        <i class="fa-solid fa-truck" style="color:var(--primary);"></i>
                        Delivery ৳40
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;font-size:.85rem;color:var(--grey);">
                        <i class="fa-solid fa-shield-halved" style="color:var(--success);"></i>
                        Fresh Guarantee
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;font-size:.85rem;color:var(--grey);">
                        <i class="fa-solid fa-rotate-left" style="color:var(--info);"></i>
                        Easy Returns
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Foods --}}
@if($related->count())
<section class="related-section">
    <div class="container">
        <div class="section-tag">🍽️ From {{ $food->category->name }}</div>
        <h2 class="section-title">You Might Also <span>Like</span></h2>
        <div class="related-grid">
            @foreach($related as $item)
            <div class="food-card">
                <a href="{{ route('food.show', $item->slug) }}" class="food-card-img" style="display:block;">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=70'">
                    @if($item->isOnSale()) <span class="food-card-badge sale">{{ $item->discountPercent() }}% OFF</span> @endif
                </a>
                <div class="food-card-body">
                    <h3 class="food-card-name"><a href="{{ route('food.show', $item->slug) }}" style="color:inherit;">{{ $item->name }}</a></h3>
                    <div class="food-card-footer">
                        <span class="food-price">৳{{ number_format($item->effectivePrice(),0) }}</span>
                        <button class="add-cart-btn" data-food-id="{{ $item->id }}" onclick="addToCart({{ $item->id }})">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    let val = parseInt(input.value) + delta;
    input.value = Math.max(1, Math.min(20, val));
}
function addToCartWithQty() {
    const qty = parseInt(document.getElementById('qtyInput').value);
    addToCart({{ $food->id }}, qty);
}
</script>
@endpush
