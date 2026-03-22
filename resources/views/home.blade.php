@extends('layouts.app')

@section('title', 'SmartFood – Order Delicious Food Online')

@push('styles')
<style>
/* ═══════════════════════════════════════
   HERO SECTION
═══════════════════════════════════════ */
.hero {
    min-height: calc(100vh - 70px);
    background: linear-gradient(135deg, #fff5f0 0%, #fff9f5 50%, #fef3ee 100%);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 60px 0;
}
/* Decorative circles */
.hero::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,107,53,.12) 0%, transparent 70%);
    top: -100px; right: -100px;
    animation: pulse 4s ease-in-out infinite;
}
.hero::after {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(192,57,43,.08) 0%, transparent 70%);
    bottom: -80px; left: 100px;
    animation: pulse 6s ease-in-out infinite reverse;
}
@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50%       { transform: scale(1.1); }
}
.hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 60px;
    position: relative;
    z-index: 2;
}
.hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--white);
    border: 1px solid rgba(255,107,53,.2);
    color: var(--primary);
    font-size: .82rem;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 50px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(255,107,53,.1);
    animation: fadeSlideDown .6s ease both;
}
.hero-title {
    font-size: clamp(2rem, 4.5vw, 3.4rem);
    font-weight: 900;
    line-height: 1.15;
    margin-bottom: 20px;
    animation: fadeSlideDown .7s ease both;
}
.hero-title .line-gradient {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
}
.hero-desc {
    font-size: 1.05rem;
    color: var(--grey);
    max-width: 480px;
    margin-bottom: 36px;
    line-height: 1.8;
    animation: fadeSlideDown .8s ease both;
}
.hero-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    animation: fadeSlideDown .9s ease both;
}
.hero-stats {
    display: flex;
    gap: 30px;
    margin-top: 44px;
    animation: fadeSlideDown 1s ease both;
}
.hero-stat-num {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--dark);
}
.hero-stat-label {
    font-size: .78rem;
    color: var(--grey);
    margin-top: 2px;
}

/* Hero image side */
.hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
    animation: fadeScaleIn 1s ease both;
}
.hero-main-img {
    width: 420px; height: 420px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 30px 80px rgba(255,107,53,.3);
    position: relative;
    z-index: 2;
    border: 8px solid var(--white);
}
/* Floating food badges */
.float-badge {
    position: absolute;
    background: var(--white);
    border-radius: 16px;
    padding: 12px 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,.12);
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 3;
    animation: float 3s ease-in-out infinite;
}
.float-badge:nth-child(2) { top: 30px; right: -20px; animation-delay: 0s; }
.float-badge:nth-child(3) { bottom: 60px; left: -30px; animation-delay: 1.5s; }
.float-badge .icon { font-size: 1.6rem; }
.float-badge .info .label { font-size: .7rem; color: var(--grey); }
.float-badge .info .val   { font-size: .9rem; font-weight: 700; }
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-10px); }
}
@keyframes fadeSlideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeScaleIn {
    from { opacity: 0; transform: scale(.9); }
    to   { opacity: 1; transform: scale(1); }
}

/* ═══════════════════════════════════════
   FEATURED SLIDER
═══════════════════════════════════════ */
.slider-section { padding: 80px 0; background: var(--white); }
.slider-wrapper {
    position: relative;
    overflow: hidden;
    margin-top: 40px;
}
.slider-track {
    display: flex;
    gap: 24px;
    transition: transform .4s ease;
}
.slider-item { flex: 0 0 280px; }
.slider-controls {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 28px;
}
.slider-btn {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: var(--white);
    border: 2px solid rgba(255,107,53,.2);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: var(--primary);
    font-size: 1rem;
    transition: var(--transition);
}
.slider-btn:hover { background: var(--primary); color: var(--white); border-color: var(--primary); }
.slider-dots {
    display: flex;
    justify-content: center;
    gap: 6px;
    margin-top: 16px;
}
.slider-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--grey-light);
    cursor: pointer;
    transition: var(--transition);
}
.slider-dot.active { background: var(--primary); width: 24px; border-radius: 4px; }

/* ═══════════════════════════════════════
   CATEGORIES SECTION
═══════════════════════════════════════ */
.categories-section { background: var(--grey-light); padding: 80px 0; }
.cat-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin-top: 40px;
}
.cat-card {
    background: var(--white);
    border-radius: 16px;
    padding: 28px 20px;
    text-align: center;
    transition: var(--transition);
    cursor: pointer;
    border: 2px solid transparent;
    text-decoration: none;
    color: var(--dark);
    display: block;
}
.cat-card:hover, .cat-card.active {
    border-color: var(--primary);
    box-shadow: var(--shadow);
    transform: translateY(-4px);
}
.cat-icon {
    font-size: 2.4rem;
    margin-bottom: 10px;
    display: block;
    transition: transform .3s ease;
}
.cat-card:hover .cat-icon { transform: scale(1.15) rotate(8deg); }
.cat-name { font-size: .88rem; font-weight: 700; }
.cat-count { font-size: .75rem; color: var(--grey); margin-top: 4px; }

/* ═══════════════════════════════════════
   POPULAR SECTION
═══════════════════════════════════════ */
.popular-section { padding: 80px 0; }
.popular-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-top: 40px;
}

/* ═══════════════════════════════════════
   PROMO BANNER
═══════════════════════════════════════ */
.promo-banner {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    border-radius: 24px;
    padding: 60px 50px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    margin: 40px 0;
    position: relative;
    overflow: hidden;
}
.promo-banner::before {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    top: -100px; right: 100px;
}
.promo-title {
    font-size: clamp(1.6rem, 2.5vw, 2.4rem);
    font-weight: 900;
    color: var(--white);
    margin-bottom: 12px;
}
.promo-sub { color: rgba(255,255,255,.85); font-size: .95rem; margin-bottom: 24px; }
.promo-img { font-size: 5rem; flex-shrink: 0; }

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 1024px) {
    .cat-grid { grid-template-columns: repeat(4, 1fr); }
    .popular-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 768px) {
    .hero-grid { grid-template-columns: 1fr; text-align: center; gap: 30px; }
    .hero-desc  { margin: 0 auto 32px; }
    .hero-actions { justify-content: center; }
    .hero-stats   { justify-content: center; }
    .hero-visual  { order: -1; }
    .hero-main-img { width: 280px; height: 280px; }
    .cat-grid { grid-template-columns: repeat(3, 1fr); }
    .popular-grid { grid-template-columns: repeat(2, 1fr); }
    .promo-banner { flex-direction: column; text-align: center; padding: 40px 24px; }
}
@media (max-width: 480px) {
    .cat-grid { grid-template-columns: repeat(2, 1fr); }
    .popular-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════════════ --}}
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            {{-- Left: Text --}}
            <div class="hero-content">
                <div class="hero-tag">
                    <span>🎉</span> Free Delivery on First Order!
                </div>

                <h1 class="hero-title">
                    Hungry? <br>
                    Order Your <br>
                    <span class="line-gradient">Favorite Food</span>
                </h1>

                <p class="hero-desc">
                    From mouthwatering burgers to aromatic biryani — SmartFood brings the best restaurants in Dhaka right to your doorstep. Fresh, fast, and delicious.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('menu') }}" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-utensils"></i>
                        Order Now
                    </a>
                    <a href="#popular" class="btn btn-outline btn-lg">
                        <i class="fa-solid fa-star"></i>
                        Top Picks
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">200+</div>
                        <div class="hero-stat-label">Menu Items</div>
                    </div>
                    <div style="width:1px;background:var(--grey-light);"></div>
                    <div>
                        <div class="hero-stat-num">5K+</div>
                        <div class="hero-stat-label">Happy Customers</div>
                    </div>
                    <div style="width:1px;background:var(--grey-light);"></div>
                    <div>
                        <div class="hero-stat-num">30 min</div>
                        <div class="hero-stat-label">Avg. Delivery</div>
                    </div>
                </div>
            </div>

            {{-- Right: Visual --}}
            <div class="hero-visual">
                {{-- Main circular food image --}}
                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80"
                     alt="Delicious Burger"
                     class="hero-main-img"
                     loading="eager">

                {{-- Floating badge 1 --}}
                <div class="float-badge">
                    <span class="icon">⭐</span>
                    <div class="info">
                        <div class="label">Average Rating</div>
                        <div class="val">4.8 / 5.0</div>
                    </div>
                </div>

                {{-- Floating badge 2 --}}
                <div class="float-badge">
                    <span class="icon">🚀</span>
                    <div class="info">
                        <div class="label">Delivery Time</div>
                        <div class="val">25 – 35 min</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     FEATURED FOODS SLIDER
═══════════════════════════════════════════════════ --}}
<section class="slider-section" id="featured">
    <div class="container">
        <div class="flex-between">
            <div>
                <span class="section-tag">✨ Featured</span>
                <h2 class="section-title">Chef's <span>Specials</span></h2>
            </div>
            <a href="{{ route('menu') }}" class="btn btn-outline btn-sm">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="slider-wrapper">
            <div class="slider-track" id="sliderTrack">
                @foreach($featuredFoods as $food)
                <div class="slider-item">
                    <div class="food-card">
                        <a href="{{ route('food.show', $food->slug) }}" class="food-card-img" style="display:block;">
                            <img src="{{ $food->imageUrl() }}"
                                 alt="{{ $food->name }}"
                                 loading="lazy"
                                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&q=70'">
                            @if($food->isOnSale())
                                <span class="food-card-badge sale">{{ $food->discountPercent() }}% OFF</span>
                            @elseif($food->is_veg)
                                <span class="food-card-badge veg">🌿 Veg</span>
                            @elseif($food->is_featured)
                                <span class="food-card-badge">Featured</span>
                            @endif
                        </a>
                        <div class="food-card-body">
                            <div class="food-card-cat">{{ $food->category->name }}</div>
                            <h3 class="food-card-name">{{ $food->name }}</h3>
                            <div class="food-card-rating">
                                <div class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($food->rating))
                                            <i class="fa-solid fa-star"></i>
                                        @elseif($i - $food->rating < 1)
                                            <i class="fa-solid fa-star-half-stroke"></i>
                                        @else
                                            <i class="fa-regular fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="rating-text">{{ $food->rating }} ({{ $food->rating_count }})</span>
                            </div>
                            <div class="food-card-footer">
                                <div>
                                    <span class="food-price">৳{{ number_format($food->effectivePrice(), 0) }}</span>
                                    @if($food->isOnSale())
                                        <span class="food-price-old">৳{{ number_format($food->price, 0) }}</span>
                                    @endif
                                </div>
                                <button class="add-cart-btn"
                                        data-food-id="{{ $food->id }}"
                                        onclick="addToCart({{ $food->id }})"
                                        title="Add to Cart">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="slider-controls">
            <button class="slider-btn" id="slidePrev" onclick="slide(-1)">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="slider-btn" id="slideNext" onclick="slide(1)">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
        <div class="slider-dots" id="sliderDots"></div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     CATEGORIES SECTION
═══════════════════════════════════════════════════ --}}
<section class="categories-section" id="categories">
    <div class="container">
        <div class="text-center">
            <span class="section-tag">🍽️ Browse</span>
            <h2 class="section-title">What Are You <span>Craving?</span></h2>
            <p class="section-subtitle" style="margin: 0 auto 0;">
                Pick a category and discover hundreds of delicious options waiting for you.
            </p>
        </div>

        <div class="cat-grid">
            @foreach($categories as $cat)
            <a href="{{ route('menu', ['category' => $cat->slug]) }}" class="cat-card">
                <span class="cat-icon">{{ $cat->icon ?? '🍽️' }}</span>
                <div class="cat-name">{{ $cat->name }}</div>
                <div class="cat-count">{{ $cat->foods_count }} items</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     PROMO BANNER
═══════════════════════════════════════════════════ --}}
<div class="container">
    <div class="promo-banner">
        <div style="position:relative;z-index:2;">
            <p class="promo-sub" style="font-size:.82rem;text-transform:uppercase;font-weight:700;letter-spacing:.1em;margin-bottom:8px;">
                🔥 Limited Offer
            </p>
            <h2 class="promo-title">Get 20% Off Your<br>First Order!</h2>
            <p class="promo-sub">Use code <strong>SMART20</strong> at checkout. Valid for new customers only.</p>
            <a href="{{ route('menu') }}" class="btn" style="background:var(--white);color:var(--primary);font-weight:700;">
                <i class="fa-solid fa-tag"></i> Claim Offer
            </a>
        </div>
        <div class="promo-img" style="position:relative;z-index:2;">🍕</div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     POPULAR ITEMS
═══════════════════════════════════════════════════ --}}
<section class="popular-section" id="popular">
    <div class="container">
        <div class="flex-between" style="flex-wrap:wrap;gap:16px;">
            <div>
                <span class="section-tag">🔥 Trending</span>
                <h2 class="section-title">Most Popular <span>Items</span></h2>
            </div>
            <a href="{{ route('menu') }}" class="btn btn-outline btn-sm">
                Full Menu <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="popular-grid">
            @foreach($popularFoods as $food)
            <div class="food-card">
                <a href="{{ route('food.show', $food->slug) }}" class="food-card-img" style="display:block;">
                    <img src="{{ $food->imageUrl() }}"
                         alt="{{ $food->name }}"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=70'">
                    @if($food->isOnSale())
                        <span class="food-card-badge sale">{{ $food->discountPercent() }}% OFF</span>
                    @elseif($food->is_veg)
                        <span class="food-card-badge veg">🌿 Veg</span>
                    @endif
                </a>
                <div class="food-card-body">
                    <div class="food-card-cat">{{ $food->category->name }}</div>
                    <h3 class="food-card-name">
                        <a href="{{ route('food.show', $food->slug) }}" style="color:inherit;">
                            {{ $food->name }}
                        </a>
                    </h3>
                    <div class="food-card-rating">
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= floor($food->rating) ? 'solid' : ($i - $food->rating < 1 ? 'solid fa-star-half-stroke' : 'regular') }} fa-star"></i>
                            @endfor
                        </div>
                        <span class="rating-text">{{ $food->rating }}</span>
                        @if($food->prep_time)
                            <span style="margin-left:auto;font-size:.75rem;color:var(--grey);">
                                <i class="fa-regular fa-clock"></i> {{ $food->prep_time }}m
                            </span>
                        @endif
                    </div>
                    <div class="food-card-footer">
                        <div>
                            <span class="food-price">৳{{ number_format($food->effectivePrice(), 0) }}</span>
                            @if($food->isOnSale())
                                <span class="food-price-old">৳{{ number_format($food->price, 0) }}</span>
                            @endif
                        </div>
                        <button class="add-cart-btn"
                                data-food-id="{{ $food->id }}"
                                onclick="addToCart({{ $food->id }})"
                                title="Add to Cart">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- How it works section --}}
<section style="background:var(--grey-light);padding:80px 0;">
    <div class="container">
        <div class="text-center" style="margin-bottom:50px;">
            <span class="section-tag">⚡ Simple & Fast</span>
            <h2 class="section-title">How <span>SmartFood</span> Works</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:30px;">
            @php
            $steps = [
                ['icon'=>'🔍','num'=>'01','title'=>'Browse Menu','desc'=>'Explore hundreds of delicious items from our curated menu.'],
                ['icon'=>'🛒','num'=>'02','title'=>'Add to Cart','desc'=>'Select your favorites and add them to your cart with one tap.'],
                ['icon'=>'📝','num'=>'03','title'=>'Place Order','desc'=>'Fill in your details and choose your preferred payment method.'],
                ['icon'=>'🚀','num'=>'04','title'=>'Fast Delivery','desc'=>'Your hot, fresh food arrives at your door in 30 minutes or less.'],
            ];
            @endphp
            @foreach($steps as $step)
            <div style="text-align:center;padding:30px 20px;background:var(--white);border-radius:20px;position:relative;transition:var(--transition);"
                 onmouseover="this.style.boxShadow='var(--shadow)';this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                <div style="font-size:2.8rem;margin-bottom:16px;">{{ $step['icon'] }}</div>
                <div style="font-size:.75rem;font-weight:800;color:var(--primary);letter-spacing:.1em;margin-bottom:6px;">STEP {{ $step['num'] }}</div>
                <h3 style="font-size:1.05rem;font-weight:700;margin-bottom:10px;">{{ $step['title'] }}</h3>
                <p style="font-size:.87rem;color:var(--grey);line-height:1.7;">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// ═══════════════════════════════════════
// FEATURED FOOD SLIDER
// ═══════════════════════════════════════
const track  = document.getElementById('sliderTrack');
const dots   = document.getElementById('sliderDots');
const items  = track ? track.querySelectorAll('.slider-item') : [];
const itemsPerView = window.innerWidth < 768 ? 1 : window.innerWidth < 1024 ? 2 : 3;
let current = 0;
const max = Math.ceil(items.length / itemsPerView) - 1;

function buildDots() {
    if (!dots) return;
    for (let i = 0; i <= max; i++) {
        const d = document.createElement('div');
        d.className = 'slider-dot' + (i === 0 ? ' active' : '');
        d.onclick = () => goTo(i);
        dots.appendChild(d);
    }
}

function goTo(index) {
    current = Math.max(0, Math.min(index, max));
    const itemWidth = items[0]?.offsetWidth + 24 || 0;
    track.style.transform = `translateX(-${current * itemsPerView * itemWidth}px)`;
    dots?.querySelectorAll('.slider-dot').forEach((d, i) => {
        d.classList.toggle('active', i === current);
    });
}

function slide(dir) { goTo(current + dir); }

buildDots();

// Auto-advance slider
let autoSlide = setInterval(() => slide(1), 4000);
track?.addEventListener('mouseenter', () => clearInterval(autoSlide));
track?.addEventListener('mouseleave', () => { autoSlide = setInterval(() => slide(1), 4000); });
</script>
@endpush
