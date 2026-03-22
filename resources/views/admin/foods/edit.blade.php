@extends('layouts.admin')

@section('title', 'Edit Food')

@section('content')
<div style="max-width:900px;">
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Edit: {{ $food->name }}</h3>
            <a href="{{ route('admin.foods.index') }}" class="btn btn-sm btn-outline">← Back</a>
        </div>

        <form action="{{ route('admin.foods.update', $food) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Basic Information</h4>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Food Name <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $food->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $food->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $food->description) }}</textarea>
            </div>

            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin:24px 0 16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Pricing</h4>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Regular Price (৳)</label>
                    <input type="number" name="price" class="form-control"
                        value="{{ old('price', $food->price) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Discount Price (৳)</label>
                    <input type="number" name="discount_price" class="form-control"
                        value="{{ old('discount_price', $food->discount_price) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Prep Time (min)</label>
                    <input type="number" name="prep_time" class="form-control"
                        value="{{ old('prep_time', $food->prep_time) }}" min="1">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <input type="number" name="rating" class="form-control"
                        value="{{ old('rating', $food->rating) }}" min="0" max="5" step="0.1">
                </div>
                <div class="form-group">
                    <label class="form-label">Rating Count</label>
                    <input type="number" name="rating_count" class="form-control"
                        value="{{ old('rating_count', $food->rating_count) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Calories (kcal)</label>
                    <input type="number" name="calories" class="form-control"
                        value="{{ old('calories', $food->calories) }}" min="0">
                </div>
            </div>

            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin:24px 0 16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Food Image</h4>

            @if($food->image)
            <div style="margin-bottom:16px;">
                <img src="{{ asset('storage/'.$food->image) }}" style="width:120px;height:120px;object-fit:cover;border-radius:12px;">
                <p style="font-size:12px;color:#94a3b8;margin-top:6px;">Current image</p>
            </div>
            @endif

            <div class="form-group">
                <div style="border:2px dashed #e2e8f0;border-radius:12px;padding:24px;text-align:center;cursor:pointer;" onclick="document.getElementById('foodImage').click()">
                    <img id="imagePreview" src="" style="max-height:150px;border-radius:12px;display:none;margin:0 auto 12px;">
                    <p style="color:#64748b;font-size:14px;">Click to upload new image</p>
                    <p style="color:#94a3b8;font-size:12px;">Leave empty to keep current</p>
                    <input type="file" id="foodImage" name="image" accept="image/*" style="display:none" onchange="previewImage(this)">
                </div>
            </div>

            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin:24px 0 16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Food Flags</h4>

            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
                @foreach([
                    ['is_featured','⭐ Featured'],
                    ['is_popular','🔥 Popular'],
                    ['is_veg','🥦 Vegetarian'],
                    ['is_available','✅ Available'],
                ] as [$field, $label])
                <label style="display:flex;align-items:center;gap:10px;padding:14px;background:#f8fafc;border-radius:10px;cursor:pointer;">
                    <input type="checkbox" name="{{ $field }}" value="1"
                        {{ old($field, $food->$field) ? 'checked' : '' }}
                        style="accent-color:#ff6b35;">
                    <span style="font-weight:600;color:#1e293b;font-size:14px;">{{ $label }}</span>
                </label>
                @endforeach
            </div>

            <div style="display:flex;gap:12px;padding-top:28px;border-top:1px solid #f1f5f9;margin-top:28px;">
                <button type="submit" class="btn btn-primary">Update Food Item</button>
                <a href="{{ route('admin.foods.index') }}" class="btn btn-outline">Cancel</a>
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
