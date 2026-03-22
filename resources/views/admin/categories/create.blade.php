@extends('layouts.admin')

@section('title', 'Add Category')

@section('content')
<div style="max-width:700px;">
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Add New Category</h3>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline">← Back</a>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Category Name <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="e.g. Burgers" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Icon (Emoji)</label>
                    <input type="text" name="icon" class="form-control"
                        value="{{ old('icon', '🍔') }}" placeholder="🍔">
                    <small style="color:#94a3b8;">Paste an emoji character</small>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control"
                        value="{{ old('sort_order', 0) }}" min="0">
                    <small style="color:#94a3b8;">Lower number = shown first</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Category Image</label>
                <div style="border:2px dashed #e2e8f0;border-radius:12px;padding:24px;text-align:center;cursor:pointer;" onclick="document.getElementById('catImage').click()">
                    <img id="imagePreview" src="" style="max-height:120px;border-radius:8px;display:none;margin:0 auto 12px;">
                    <svg id="uploadIcon" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" style="margin:0 auto 8px;display:block;"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p style="color:#64748b;font-size:14px;">Click to upload image</p>
                    <p style="color:#94a3b8;font-size:12px;">PNG, JPG up to 2MB</p>
                    <input type="file" id="catImage" name="image" accept="image/*" style="display:none" onchange="previewImage(this)">
                </div>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;">
                <button type="submit" class="btn btn-primary">Create Category</button>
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
            document.getElementById('uploadIcon').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
