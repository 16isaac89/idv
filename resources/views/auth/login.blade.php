@extends('layouts.app')
@section('content')
<div class="idv-login-card">
  {{-- Uganda flag stripe --}}
  <div class="idv-login-flag-bar"></div>

  <div class="idv-login-body">
    <div class="idv-login-logo">
      <h1 class="idv-login-title">
        PROJECT ONE
        <span class="idv-beta-badge">BETA</span>
      </h1>
      <p class="idv-login-subtitle">IDV Data Collection Platform · Uganda</p>
    </div>

    <div class="idv-login-divider"></div>

    @if(session('message'))
      <div class="idv-alert idv-alert-warning mb-3">
        <i class="fas fa-info-circle"></i>
        <span>{{ session('message') }}</span>
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="form-group">
        <label for="email">{{ trans('global.login_email') }}</label>
        <input id="email" name="email" type="email"
               class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
               required autocomplete="email" autofocus
               placeholder="you@example.com"
               value="{{ old('email', null) }}">
        @if($errors->has('email'))
          <div class="invalid-feedback">{{ $errors->first('email') }}</div>
        @endif
      </div>

      <div class="form-group">
        <label for="password">{{ trans('global.login_password') }}</label>
        <input id="password" name="password" type="password"
               class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
               required placeholder="••••••••">
        @if($errors->has('password'))
          <div class="invalid-feedback">{{ $errors->first('password') }}</div>
        @endif
      </div>

      <div class="form-group d-flex justify-content-between align-items-center">
        <div class="form-check">
          <input class="form-check-input" name="remember" type="checkbox" id="remember">
          <label class="form-check-label" for="remember" style="font-size:0.85rem;">
            {{ trans('global.remember_me') }}
          </label>
        </div>
        @if(Route::has('password.request'))
          <a href="{{ route('password.request') }}" style="font-size:0.85rem; color:var(--idv-primary-light);">
            {{ trans('global.forgot_password') }}
          </a>
        @endif
      </div>

      <button type="submit" class="btn btn-primary idv-login-btn">
        <i class="fas fa-sign-in-alt mr-2"></i>{{ trans('global.login') }}
      </button>
    </form>
  </div>

  <div class="idv-login-footer">
    <p>Ministry of Local Government &amp; Community Development</p>
    <p>Uganda · IDV Beta v1.0</p>
  </div>
</div>
@endsection
