@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div style="max-width:1100px;margin:0 auto;padding:48px 20px;">

    <div style="margin-bottom:32px;">
        <h1 style="font-size:28px;font-weight:700;color:#1e293b;">My Profile</h1>
        <p style="color:#64748b;margin-top:4px;">Manage your account information</p>
    </div>

    <div style="display:grid;grid-template-columns:240px 1fr;gap:24px;align-items:start;">

        {{-- Sidebar --}}
        <div style="background:white;border-radius:16px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
            <div style="display:flex;flex-direction:column;align-items:center;text-align:center;padding:20px 0;border-bottom:1px solid #f1f5f9;margin-bottom:16px;">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,#ff6b35,#e53e3e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:26px;margin-bottom:12px;">
                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                </div>
                <div style="font-weight:700;color:#1e293b;">{{ Auth::user()->name }}</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px;">{{ Auth::user()->email }}</div>
            </div>

            <nav style="display:flex;flex-direction:column;gap:4px;">
                <a href="{{ route('dashboard.index') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:14px;color:#64748b;">
                    📦 My Orders
                </a>
                <a href="{{ route('dashboard.profile') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;background:#fef2ee;color:#ff6b35;">
                    👤 Profile
                </a>
                <a href="{{ route('menu') }}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:14px;color:#64748b;">
                    🍔 Browse Menu
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;font-size:14px;color:#ef4444;background:none;border:none;cursor:pointer;width:100%;font-family:'Poppins',sans-serif;">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </div>

        {{-- Profile Form --}}
        <div>
            <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
                <h2 style="font-size:18px;font-weight:700;color:#1e293b;margin-bottom:24px;">Personal Information</h2>

                @if(session('success'))
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;padding:14px 18px;border-radius:10px;margin-bottom:24px;font-size:14px;display:flex;align-items:center;gap:8px;">
                    ✅ {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:14px 18px;border-radius:10px;margin-bottom:24px;font-size:14px;">
                    <ul style="margin:0;padding-left:16px;">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('dashboard.profile.update') }}" method="POST">
                    @csrf @method('POST')

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                                required
                                onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                                style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                                placeholder="01XXXXXXXXX"
                                onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                        </div>
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                            style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                            required
                            onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>

                    <div style="margin-bottom:28px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">Delivery Address</label>
                        <textarea name="address" rows="3"
                            style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;resize:none;box-sizing:border-box;"
                            placeholder="Your default delivery address..."
                            onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">{{ old('address', Auth::user()->address) }}</textarea>
                    </div>

                    <button type="submit"
                        style="padding:13px 32px;background:linear-gradient(135deg,#ff6b35,#e53e3e);color:white;border:none;border-radius:10px;font-family:'Poppins',sans-serif;font-size:15px;font-weight:600;cursor:pointer;transition:all 0.3s;"
                        onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(255,107,53,0.35)'"
                        onmouseout="this.style.transform='';this.style.boxShadow=''">
                        Save Changes ✓
                    </button>
                </form>
            </div>

            {{-- Change Password --}}
            <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,0.06);margin-top:20px;">
                <h2 style="font-size:18px;font-weight:700;color:#1e293b;margin-bottom:6px;">Change Password</h2>
                <p style="color:#94a3b8;font-size:13px;margin-bottom:24px;">Leave blank if you don't want to change it</p>

                <form action="{{ route('dashboard.profile.update') }}" method="POST">
                    @csrf @method('POST')
                    {{-- Hidden to indicate password change --}}
                    <input type="hidden" name="change_password" value="1">

                    {{-- Keep current profile data --}}
                    <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                    <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">New Password</label>
                            <input type="password" name="password"
                                style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                                placeholder="Min 8 characters"
                                onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:border-color 0.2s;box-sizing:border-box;"
                                placeholder="Same as above"
                                onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                        </div>
                    </div>

                    <button type="submit"
                        style="padding:13px 32px;background:#f1f5f9;color:#475569;border:none;border-radius:10px;font-family:'Poppins',sans-serif;font-size:15px;font-weight:600;cursor:pointer;transition:all 0.3s;"
                        onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
