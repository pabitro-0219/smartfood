{{-- ============================================================ --}}
{{-- FILE: resources/views/menu.blade.php                       --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', 'Menu – SmartFood')

@push('styles')
<style>
.page-header {
    background: linear-gradient(135deg, #1A1A2E 0%, #2D2D44 100%);
    padding: 60px 0 50px;
    color: var(--white);
    text-align: center;
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><circle cx="40" cy="40" r="30" fill="none" stroke="rgba(255,107,53,0.08)" stroke-width="20"/></svg>') center/200px repeat;
}
.page-header h1 { font-size: 2.4rem; font-weight: 800; margin-bottom: 8px; position: relative; }
.page-header p  { color: rgba(255,255,255,.7); position: relative; }

/* Filter Bar */
.filter-bar {
    background: var(--white);
    border-bottom: 1px solid var(--grey-light);
    padding: 20px 0;
    position: sticky;
    top: 70px;
    z-index: 100;
    box-shadow: 0 4px 20px rgba(0,0,0,.06);
}
.filter-inner { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }

/* Search box */
.search-box {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 400px;
}
.search-box input {
    width: 100%;
    padding: 11px 16px 11px 44px;
    border: 2px solid var(--grey-light);
    border-radius: 50px;
    font-family: Poppins, sans-serif;
    font-size: .9rem;
    outline: none;
    transition: var(--transition);
}
.search-box input:focus { border-color: var(--primary); }
.search-box i {
    position: absolute;
    left: 16px; top: 50%;
    transform: translateY(-50%);
    color: var(--grey);
}

/* Category filter pills */
.cat-pills { display: flex; gap: 8px; flex-wrap: wrap; }
.cat-pill {
    padding: 8px 18px;
    border-radius: 50px;
    border: 2px solid var(--grey-light);
    background: var(--white);
    font-family: Poppins, sans-serif;
    font-size: .82rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    color: var(--dark);
    text-decoration: none;
    display: inline-block;
}
.cat-pill:hover, .cat-pill.active {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

/* Sort select */
.sort-select {
    padding: 11px 18px;
    border: 2px solid var(--grey-light);
    border-radius: 50px;
    font-family: Poppins, sans-serif;
    font-size: .85rem;
    font-weight: 600;
    outline: none;
    cursor: pointer;
    background: var(--white);
    transition: var(--transition);
}
.sort-select:focus { border-color: var(--primary); }

/* Food grid */
.menu-section { padding: 50px 0 80px; }
.food-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}
.no-results {
    grid-column: 1/-1;
    text-align: center;
    padding: 80px 0;
    color: var(--grey);
}
.no-results .icon { font-size: 4rem; margin-bottom: 16px; }

@media (max-width: 1024px) { .food-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px)  { .food-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .food-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Our Full Menu</h1>
    <p>{{ $foods->total() }} delicious items available</p>
</div>

<div class="filter-bar">
    <div class="container">
        <form method="GET" action="{{ route('menu') }}" class="filter-inner" id="filterForm">
            {{-- Search --}}
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text"
                       name="search"
                       id="searchInput"
                       placeholder="Search food items..."
                       value="{{ request('search') }}"
                       autocomplete="off">
            </div>

            {{-- Category pills --}}
            <div class="cat-pills">
                <a href="{{ route('menu', array_merge(request()->except('category', 'page'))) }}"
                   class="cat-pill {{ !request('category') ? 'active' : '' }}">
                    All
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('menu', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                   class="cat-pill {{ request('category') == $cat->slug ? 'active' : '' }}">
                    {{ $cat->icon }} {{ $cat->name }}
                </a>
                @endforeach
            </div>

            {{-- Sort --}}
            <select name="sort" class="sort-select" onchange="this.form.submit()">
                <option value=""      {{ request('sort')==''?'selected':'' }}>Default</option>
                <option value="rating" {{ request('sort')=='rating'?'selected':'' }}>Top Rated</option>
                <option value="price_asc"  {{ request('sort')=='price_asc'?'selected':'' }}>Price ↑</option>
                <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Price ↓</option>
            </select>
        </form>
    </div>
</div>

<section class="menu-section">
    <div class="container">
        <div class="food-grid" id="foodGrid">
            @forelse($foods as $food)
            <div class="food-card food-item"
                 data-name="{{ strtolower($food->name) }}"
                 data-category="{{ strtolower($food->category->name) }}">
                <a href="{{ route('food.show', $food->slug) }}" class="food-card-img" style="display:block;">
                    <img src="{{ $food->imageUrl() }}"
                         alt="{{ $food->name }}"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=70'">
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
                    <h3 class="food-card-name">
                        <a href="{{ route('food.show', $food->slug) }}" style="color:inherit;">{{ $food->name }}</a>
                    </h3>
                    <div class="food-card-rating">
                        <div class="stars">
                            @for($i=1;$i<=5;$i++)
                                <i class="fa-{{ $i<=floor($food->rating)?'solid':($i-$food->rating<1?'solid fa-star-half-stroke':'regular') }} fa-star"></i>
                            @endfor
                        </div>
                        <span class="rating-text">{{ $food->rating }} ({{ $food->rating_count }})</span>
                        @if($food->prep_time)
                        <span style="margin-left:auto;font-size:.74rem;color:var(--grey)">
                            <i class="fa-regular fa-clock"></i> {{ $food->prep_time }}m
                        </span>
                        @endif
                    </div>
                    <div class="food-card-footer">
                        <div>
                            <span class="food-price">৳{{ number_format($food->effectivePrice(),0) }}</span>
                            @if($food->isOnSale())
                                <span class="food-price-old">৳{{ number_format($food->price,0) }}</span>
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
            @empty
            <div class="no-results">
                <div class="icon">🔍</div>
                <h3>No food items found</h3>
                <p>Try a different search term or browse another category.</p>
                <a href="{{ route('menu') }}" class="btn btn-primary mt-3">Clear Filters</a>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($foods->hasPages())
        <div class="pagination">
            {{-- Custom styled pagination --}}
            @if($foods->onFirstPage())
                <span class="disabled"><i class="fa-solid fa-chevron-left"></i></span>
            @else
                <a href="{{ $foods->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>
            @endif

            @foreach($foods->getUrlRange(1, $foods->lastPage()) as $page => $url)
                @if($page == $foods->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($foods->hasMorePages())
                <a href="{{ $foods->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>
            @else
                <span class="disabled"><i class="fa-solid fa-chevron-right"></i></span>
            @endif
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
// Live JS search filter (client-side, enhances server search)
const searchInput = document.getElementById('searchInput');
let timer;
searchInput?.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        const q = searchInput.value.trim().toLowerCase();
        document.querySelectorAll('.food-item').forEach(card => {
            const name = card.dataset.name || '';
            const cat  = card.dataset.category || '';
            card.style.display = (name.includes(q) || cat.includes(q)) ? '' : 'none';
        });
    }, 200);
});
</script>
@endpush

{{-- ============================================================ --}}
{{-- FILE: resources/views/food-detail.blade.php                 --}}
{{-- ============================================================ --}}
{{-- NOTE: Save separately as food-detail.blade.php --}}
