@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3 class="card-title">All Categories</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Icon</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Foods</th>
                    <th>Status</th>
                    <th>Sort</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:28px;">{{ $cat->icon }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            @if($cat->image)
                            <img src="{{ asset('storage/'.$cat->image) }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                            @endif
                            <strong>{{ $cat->name }}</strong>
                        </div>
                    </td>
                    <td><code style="background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:12px;">{{ $cat->slug }}</code></td>
                    <td>
                        <span style="font-weight:600;color:#ff6b35;">{{ $cat->foods_count }}</span> foods
                    </td>
                    <td>
                        @if($cat->is_active)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </td>
                    <td>{{ $cat->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete this category? Foods in it won\'t be deleted.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#94a3b8;padding:48px;">
                        No categories yet. <a href="{{ route('admin.categories.create') }}" style="color:#ff6b35;">Add one →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
