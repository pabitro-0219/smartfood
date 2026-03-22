@extends('layouts.admin')

@section('title', 'Add Food')

@section('content')
<div style="max-width:900px;">
    <div class="admin-card">
        <div class="card-header">
            <h3 class="card-title">Add New Food Item</h3>
            <a href="{{ route('admin.foods.index') }}" class="btn btn-sm btn-outline">← Back</a>
        </div>

        <form action="{{ route('admin.foods.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Basic Info --}}
            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Basic Information</h4>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Food Name <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="e.g. Crispy Chicken Burger" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Category <span style="color:red">*</span></label>
                    <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe the food item...">{{ old('description') }}</textarea>
            </div>

            {{-- Pricing --}}
            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin:24px 0 16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Pricing</h4>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Regular Price (৳) <span style="color:red">*</span></label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price') }}" min="0" step="0.01" placeholder="250" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Discount Price (৳)</label>
                    <input type="number" name="discount_price" class="form-control"
                        value="{{ old('discount_price') }}" min="0" step="0.01" placeholder="Leave empty for no discount">
                </div>

                <div class="form-group">
                    <label class="form-label">Prep Time (minutes)</label>
                    <input type="number" name="prep_time" class="form-control"
                        value="{{ old('prep_time', 20) }}" min="1">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label class="form-label">Rating (0–5)</label>
                    <input type="number" name="rating" class="form-control"
                        value="{{ old('rating', 4.0) }}" min="0" max="5" step="0.1">
                </div>

                <div class="form-group">
                    <label class="form-label">Rating Count</label>
                    <input type="number" name="rating_count" class="form-control"
                        value="{{ old('rating_count', 0) }}" min="0">
                </div>

                <div class="form-group">
                    <label class="form-label">Calories (kcal)</label>
                    <input type="number" name="calories" class="form-control"
                        value="{{ old('calories') }}" min="0" placeholder="e.g. 450">
                </div>
            </div>

            {{-- Image --}}
            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin:24px 0 16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Food Image</h4>

            <div class="form-group">
                <div style="border:2px dashed #e2e8f0;border-radius:12px;padding:32px;text-align:center;cursor:pointer;" onclick="document.getElementById('foodImage').click()">
                    <img id="imagePreview" src="" style="max-height:180px;border-radius:12px;display:none;margin:0 auto 12px;">
                    <svg id="uploadIcon" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" style="margin:0 auto 12px;display:block;"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p style="color:#64748b;font-size:14px;font-weight:500;">Click to upload food image</p>
                    <p style="color:#94a3b8;font-size:12px;margin-top:4px;">PNG, JPG, WEBP – max 2MB</p>
                    <input type="file" id="foodImage" name="image" accept="image/*" style="display:none" onchange="previewImage(this)">
                </div>
            </div>

            {{-- Flags --}}
            <h4 style="color:#ff6b35;font-size:14px;font-weight:600;letter-spacing:1px;text-transform:uppercase;margin:24px 0 16px;padding-bottom:8px;border-bottom:2px solid #fef2ee;">Food Flags</h4>

            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
                @foreach([
                    ['is_featured','⭐ Featured','Show in hero slider'],
                    ['is_popular','🔥 Popular','Show in popular section'],
                    ['is_veg','🥦 Vegetarian','Vegetarian item'],
                    ['is_available','✅ Available','Currently available'],
                ] as [$field, $label, $hint])
                <label style="display:flex;align-items:flex-start;gap:10px;padding:14px;background:#f8fafc;border-radius:10px;cursor:pointer;border:2px solid transparent;transition:all 0.2s;" onmouseover="this.style.borderColor='#ff6b35'" onmouseout="this.style.borderColor='transparent'">
                    <input type="checkbox" name="{{ $field }}" value="1"
                        {{ old($field, $field === 'is_available' ? '1' : '0') == '1' ? 'checked' : '' }}
                        style="margin-top:2px;accent-color:#ff6b35;">
                    <div>
                        <div style="font-weight:600;color:#1e293b;font-size:14px;">{{ $label }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $hint }}</div>
                    </div>
                </label>
                @endforeach
            </div>

            <div style="display:flex;gap:12px;padding-top:28px;border-top:1px solid #f1f5f9;margin-top:28px;">
                <button type="submit" class="btn btn-primary">Add Food Item</button>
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
            document.getElementById('uploadIcon').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
