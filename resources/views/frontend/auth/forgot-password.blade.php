@extends('frontend.layouts.app')
@section('title', 'Forgot Password — Durable Suitcase House')

@section('content')
<div style="background:linear-gradient(135deg, #142D4E 0%, #0F2137 100%); padding:52px 0; text-align:center; color:#ffffff; border-bottom:2px solid #C59A55;">
  <div class="container">
    <span style="font-size:0.75rem; font-weight:800; letter-spacing:3px; text-transform:uppercase; color:#C59A55; display:block; margin-bottom:8px;">Account Recovery</span>
    <h1 style="font-family:var(--font-serif); font-size:clamp(1.8rem, 3.5vw, 2.5rem); font-weight:700; color:#ffffff; margin:0;">Forgot Password?</h1>
  </div>
</div>

<div class="container py-5" style="background:#fbf9f4; min-height:55vh;">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:14px; padding:36px 32px; box-shadow:0 8px 30px rgba(20,45,78,0.08);">
        <h5 style="font-family:var(--font-serif); font-size:1.4rem; font-weight:700; color:#142D4E; margin-bottom:6px; text-align:center;">Reset Your Password</h5>
        <p class="text-center text-muted small mb-4">Enter your email address and we'll send you a password reset link.</p>

        @if(session('status'))
          <div class="alert alert-success small rounded-3 mb-4">
            <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
          @csrf
          <div class="mb-4">
            <label class="small fw-bold d-block mb-1" style="color:#142D4E;">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" style="border:1.5px solid #cbd5e1; border-radius:8px; padding:11px 14px; font-size:0.92rem;" placeholder="name@example.com" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <button type="submit" class="w-100" style="background:#142D4E; color:#ffffff; border:none; border-radius:8px; padding:13px 20px; font-weight:700; font-size:0.95rem; letter-spacing:0.4px; box-shadow:0 4px 12px rgba(20,45,78,0.22); cursor:pointer;">
            Send Reset Link
          </button>
        </form>

        <div class="text-center mt-4">
          <a href="{{ route('login') }}" class="small fw-bold" style="color:#142D4E;">
            <i class="bi bi-arrow-left me-1"></i> Back to Login
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
