@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:60px 20px;background:linear-gradient(135deg,#fff5f0,#fff);">
    <div style="width:100%;max-width:480px;">

        <div style="text-align:center;margin-bottom:36px;">
            <div style="font-size:32px;margin-bottom:8px;">🍔</div>
            <h1 style="font-size:28px;font-weight:700;color:#1e293b;">Create Account</h1>
            <p style="color:#64748b;margin-top:6px;">Join thousands of happy SmartFood customers</p>
        </div>

        <div style="background:white;border-radius:20px;padding:36px;box-shadow:0 4px 40px rgba(0,0,0,0.08);">

            @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:14px;border-radius:10px;margin-bottom:20px;font-size:14px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            style="width:100%;padding:12px 14px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                            placeholder="John Doe" required
                            onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            style="width:100%;padding:12px 14px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                            placeholder="01XXXXXXXXX"
                            onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        style="width:100%;padding:12px 14px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                        placeholder="your@email.com" required
                        onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Delivery Address</label>
                    <textarea name="address" rows="2"
                        style="width:100%;padding:12px 14px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;resize:none;box-sizing:border-box;"
                        placeholder="House #, Road #, Area, City"
                        onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">{{ old('address') }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Password *</label>
                        <input type="password" name="password"
                            style="width:100%;padding:12px 14px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                            placeholder="Min 8 chars" required
                            onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Confirm Password *</label>
                        <input type="password" name="password_confirmation"
                            style="width:100%;padding:12px 14px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                            placeholder="Same as above" required
                            onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>
                </div>

                <button type="submit"
                    style="width:100%;padding:14px;background:linear-gradient(135deg,#ff6b35,#e53e3e);color:white;border:none;border-radius:10px;font-family:'Poppins',sans-serif;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s;"
                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(255,107,53,0.4)'"
                    onmouseout="this.style.transform='';this.style.boxShadow=''">
                    Create My Account 🚀
                </button>
            </form>

            <div style="text-align:center;margin-top:20px;">
                <p style="color:#94a3b8;font-size:14px;">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color:#ff6b35;font-weight:600;text-decoration:none;">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
