@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:60px 20px;background:linear-gradient(135deg,#fff5f0,#fff);">
    <div style="width:100%;max-width:440px;">

        <div style="text-align:center;margin-bottom:36px;">
            <div style="font-size:32px;margin-bottom:8px;">👋</div>
            <h1 style="font-size:28px;font-weight:700;color:#1e293b;">Welcome Back!</h1>
            <p style="color:#64748b;margin-top:6px;">Sign in to your SmartFood account</p>
        </div>

        <div style="background:white;border-radius:20px;padding:36px;box-shadow:0 4px 40px rgba(0,0,0,0.08);">

            @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:14px;border-radius:10px;margin-bottom:20px;font-size:14px;">
                {{ $errors->first() }}
            </div>
            @endif

            @if(session('success'))
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;padding:14px;border-radius:10px;margin-bottom:20px;font-size:14px;">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-size:14px;font-weight:600;color:#374151;margin-bottom:8px;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        style="width:100%;padding:13px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:all 0.2s;box-sizing:border-box;"
                        placeholder="your@email.com" required
                        onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                </div>

                <div style="margin-bottom:24px;">
                    <label style="display:block;font-size:14px;font-weight:600;color:#374151;margin-bottom:8px;">Password</label>
                    <input type="password" name="password"
                        style="width:100%;padding:13px 16px;border:2px solid #e5e7eb;border-radius:10px;font-family:'Poppins',sans-serif;font-size:14px;outline:none;transition:all 0.2s;box-sizing:border-box;"
                        placeholder="••••••••" required
                        onfocus="this.style.borderColor='#ff6b35'" onblur="this.style.borderColor='#e5e7eb'">
                </div>

                <button type="submit"
                    style="width:100%;padding:14px;background:linear-gradient(135deg,#ff6b35,#e53e3e);color:white;border:none;border-radius:10px;font-family:'Poppins',sans-serif;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s;"
                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(255,107,53,0.4)'"
                    onmouseout="this.style.transform='';this.style.boxShadow=''">
                    Sign In →
                </button>
            </form>

            <div style="text-align:center;margin-top:20px;">
                <p style="color:#94a3b8;font-size:14px;">
                    Don't have an account?
                    <a href="{{ route('register') }}" style="color:#ff6b35;font-weight:600;text-decoration:none;">Register here</a>
                </p>
            </div>

            <div style="margin-top:20px;padding-top:20px;border-top:1px solid #f1f5f9;text-align:center;">
                <a href="{{ route('admin.login') }}" style="color:#94a3b8;font-size:13px;text-decoration:none;">Admin? Login here →</a>
            </div>
        </div>
    </div>
</div>
@endsection
