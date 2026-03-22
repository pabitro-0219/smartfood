@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
<div style="max-width:700px;">
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Edit: {{ $category->name }}</h3>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline">← Back</a>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Category Name <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $category->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Icon (Emoji)</label>
                    <input type="text" name="icon" class="form-control"
                        value="{{ old('icon', $category->icon) }}">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control"
                        value="{{ old('sort_order', $category->sort_order) }}" min="0">
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', $category->is_active) == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $category->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Category Image</label>
                @if($category->image)
                <div style="margin-bottom:12px;">
                    <img src="{{ asset('storage/'.$category->image) }}" style="width:100px;height:100px;object-fit:cover;border-radius:8px;">
                    <p style="font-size:12px;color:#94a3b8;margin-top:4px;">Current image</p>
                </div>
                @endif
                <div style="border:2px dashed #e2e8f0;border-radius:12px;padding:24px;text-align:center;cursor:pointer;" onclick="document.getElementById('catImage').click()">
                    <img id="imagePreview" src="" style="max-height:120px;border-radius:8px;display:none;margin:0 auto 12px;">
                    <p style="color:#64748b;font-size:14px;">Click to upload new image</p>
                    <p style="color:#94a3b8;font-size:12px;">Leave empty to keep current</p>
                    <input type="file" id="catImage" name="image" accept="image/*" style="display:none" onchange="previewImage(this)">
                </div>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;">
                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
