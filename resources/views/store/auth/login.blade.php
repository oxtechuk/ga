@extends('store.layouts.app')
@section('title', __('تسجيل الدخول | GR Motors'))

@section('content')
<div style="background: var(--color-bg); min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    
    <div style="background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-card); padding: 48px; width: 100%; max-width: 450px; text-align: center;">
        <a href="{{ route('store.home') }}" class="site-logo" style="justify-content: center; font-size: 32px; margin-bottom: 24px;">
            <span class="logo-gr">GR</span><span class="logo-motors" style="color: var(--color-text);">Motors</span>
        </a>
        
        <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 8px;">{{ __('مرحباً بك مجدداً') }}</h1>
        <p style="color: var(--color-text-muted); margin-bottom: 32px;">{{ __('قم بتسجيل الدخول برقم الموبايل لمتابعة حجوزاتك') }}</p>

        <form action="{{ route('store.auth.login.post') }}" method="POST" style="text-align: right;">
            @csrf
            
            <div class="form-group">
                <label class="form-label" style="text-align: right;">{{ __('رقم الموبايل') }}</label>
                <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" required dir="ltr">
            </div>

            <div class="form-group" style="margin-top: 20px;">
                <label class="form-label" style="text-align: right;">{{ __('كلمة المرور (اختياري)') }}</label>
                <input type="password" name="password" class="form-control" placeholder="****">
                <small class="text-muted">{{ __('اذا كان هذا اول دخول لك، سيتم انشاء حسابك تلقائياً.') }}</small>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="justify-content: center; margin-top: 24px; padding: 14px; font-size: 16px;">
                {{ __('دخول / تسجيل') }} <i class="bi bi-box-arrow-in-right"></i>
            </button>
        </form>
    </div>

</div>
@endsection
