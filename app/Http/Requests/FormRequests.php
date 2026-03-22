<?php
// =====================================================================
// FILE: app/Http/Requests/StoreFoodRequest.php
// =====================================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreFoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    public function rules(): array
    {
        return [
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'nullable|string|max:2000',
            'price'          => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'         => 'nullable|numeric|min:0|max:5',
            'rating_count'   => 'nullable|integer|min:0',
            'calories'       => 'nullable|integer|min:0',
            'prep_time'      => 'nullable|integer|min:1',
            'is_featured'    => 'nullable|boolean',
            'is_popular'     => 'nullable|boolean',
            'is_veg'         => 'nullable|boolean',
            'is_available'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'discount_price.lt' => 'Discount price must be less than the regular price.',
            'category_id.exists' => 'Please select a valid category.',
            'image.max' => 'Image must not exceed 2MB.',
        ];
    }
}


// =====================================================================
// FILE: app/Http/Requests/StoreCategoryRequest.php
// =====================================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:100|unique:categories,name',
            'icon'       => 'nullable|string|max:10',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }
}


// =====================================================================
// FILE: app/Http/Requests/StoreCheckoutRequest.php
// =====================================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authentication checked in controller
    }

    public function rules(): array
    {
        return [
            'customer_name'     => 'required|string|max:255',
            'customer_phone'    => 'required|string|max:20',
            'customer_email'    => 'required|email|max:255',
            'delivery_city'     => 'required|string|max:100',
            'delivery_address'  => 'required|string|max:500',
            'payment_method'    => 'required|in:cash_on_delivery,bkash,nagad,card',
            'notes'             => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'    => 'Please enter your full name.',
            'customer_phone.required'   => 'Please enter your phone number.',
            'customer_email.required'   => 'Please enter your email address.',
            'delivery_city.required'    => 'Please enter your city.',
            'delivery_address.required' => 'Please enter your delivery address.',
            'payment_method.required'   => 'Please select a payment method.',
            'payment_method.in'         => 'Please select a valid payment method.',
        ];
    }
}


// =====================================================================
// FILE: app/Http/Requests/UpdateProfileRequest.php
// =====================================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $userId = Auth::id();
        $rules = [
            'name'    => 'required|string|max:255',
            'email'   => "required|email|unique:users,email,{$userId}",
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ];

        // Only validate password if it's being changed
        if ($this->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        return $rules;
    }
}
