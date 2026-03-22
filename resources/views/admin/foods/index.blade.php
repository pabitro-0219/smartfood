@extends('layouts.admin')

@section('title', 'Foods')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3 class="card-title">All Foods <span style="color:#94a3b8;font-size:14px;font-weight:400;">({{ $foods->total() }} total)</span></h3>
        <a href="{{ route('admin.foods.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Food
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter bar --}}
    <form method="GET" style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search foods..." class="form-control" style="max-width:250px;">
        <select name="category" class="form-control" style="max-width:200px;">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route('admin.foods.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Rating</th>
                    <th>Flags</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($foods as $food)
                <tr>
                    <td>
                        <img src="{{ $food->imageUrl() }}" style="width:56px;height:56px;border-radius:10px;object-fit:cover;">
                    </td>
                    <td>
                        <div style="font-weight:600;color:#1e293b;">{{ $food->name }}</div>
                        @if($food->isOnSale())
                            <span class="badge badge-danger">{{ $food->discountPercent() }}% OFF</span>
                        @endif
                    </td>
                    <td>{{ $food->category->name ?? '—' }}</td>
                    <td>
                        @if($food->isOnSale())
                            <div style="font-weight:700;color:#ff6b35;">৳{{ number_format($food->discount_price) }}</div>
                            <div style="font-size:12px;color:#94a3b8;text-decoration:line-through;">৳{{ number_format($food->price) }}</div>
                        @else
                            <strong>৳{{ number_format($food->price) }}</strong>
                        @endif
                    </td>
                    <td>
                        <span style="color:#f59e0b;">★</span> {{ number_format($food->rating,1) }}
                        <span style="color:#94a3b8;font-size:12px;">({{ $food->rating_count }})</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;flex-wrap:wrap;">
                            @if($food->is_featured) <span class="badge badge-info">⭐ Featured</span> @endif
                            @if($food->is_popular) <span class="badge badge-warning">🔥 Popular</span> @endif
                            @if($food->is_veg) <span class="badge badge-success">🥦 Veg</span> @endif
                        </div>
                    </td>
                    <td>
                        @if($food->is_available)
                            <span class="badge badge-success">Available</span>
                        @else
                            <span class="badge badge-danger">Unavailable</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('admin.foods.edit', $food) }}" class="btn btn-sm btn-outline">Edit</a>
                            <form action="{{ route('admin.foods.destroy', $food) }}" method="POST" onsubmit="return confirm('Delete this food item?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Del</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#94a3b8;padding:48px;">
                        No food items found. <a href="{{ route('admin.foods.create') }}" style="color:#ff6b35;">Add one →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $foods->links() }}
    </div>
</div>
@endsection
