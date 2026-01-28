@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="max-width: 500px; margin: 80px auto; padding: 0 32px;">
  <h1 style="text-align: center; margin-bottom: 32px;">Admin Login</h1>

  @if ($errors->any())
    <div style="padding: 12px 16px; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 24px;">
      @foreach ($errors->all() as $error)
        <p style="margin: 0; font-size: 14px;">{{ $error }}</p>
      @endforeach
    </div>
  @endif

  <form method="POST" action="{{ route('login') }}" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 32px;">
    @csrf

    <div style="margin-bottom: 24px;">
      <label for="email" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">Email</label>
      <input 
        type="email" 
        id="email" 
        name="email" 
        value="{{ old('email') }}" 
        required 
        autofocus 
        style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
      >
      @error('email')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="margin-bottom: 24px;">
      <label for="password" style="display: block; font-weight: 600; margin-bottom: 8px; color: #111827;">Password</label>
      <input 
        type="password" 
        id="password" 
        name="password" 
        required 
        style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
      >
      @error('password')
        <span style="color: #dc2626; font-size: 14px;">{{ $message }}</span>
      @enderror
    </div>

    <div style="margin-bottom: 24px;">
      <label style="display: flex; align-items: center; cursor: pointer;">
        <input type="checkbox" name="remember" style="margin-right: 8px;">
        <span style="font-size: 14px; color: #6b7280;">Remember me</span>
      </label>
    </div>

    <button 
      type="submit" 
      style="width: 100%; padding: 12px; background: #111827; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;"
    >
      Login
    </button>
  </form>
</div>
@endsection
