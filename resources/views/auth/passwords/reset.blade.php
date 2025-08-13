@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">{{ __('Reset Password') }}</div>
        <div class="card-body">
          <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            {{-- Email --}}
            <div class="row mb-3">
              <label for="email" class="col-md-4 col-form-label text-md-end">
                {{ __('Email Address') }}
              </label>
              <div class="col-md-6">
                <input
                  id="email"
                  type="email"
                  class="form-control @error('email') is-invalid @enderror"
                  name="email"
                  value="{{ $email ?? old('email') }}"
                  required autocomplete="email" autofocus
                >
                @error('email')
                  <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                @enderror
              </div>
            </div>

 {{-- Password --}}
<div class="row mb-3">
  <label for="password" class="col-md-4 col-form-label text-md-end">
    {{ __('Password') }}
  </label>
  <div class="col-md-6">
    <div style="position: relative;">
      <input
        id="password"
        type="password"
        class="form-control @error('password') is-invalid @enderror"
        name="password"
        required autocomplete="new-password"
        minlength="8"
        style="padding-right: 2.5rem;"
      >
      <!-- start with fa-eye-slash (closed eye) -->
      <i
        id="togglePassword"
        class="fa fa-eye-slash"
        style="
          position: absolute;
          top: 50%;
          right: 1rem;
          transform: translateY(-50%);
          cursor: pointer;
        "
      ></i>
    </div>
    @error('password')
      <span class="invalid-feedback d-block" role="alert">
        <strong>{{ $message }}</strong>
      </span>
    @enderror
  </div>
</div>

{{-- Confirm Password --}}
<div class="row mb-3">
  <label for="password-confirm" class="col-md-4 col-form-label text-md-end">
    {{ __('Confirm Password') }}
  </label>
  <div class="col-md-6">
    <div style="position: relative;">
      <input
        id="password-confirm"
        type="password"
        class="form-control"
        name="password_confirmation"
        required autocomplete="new-password"
        minlength="8"
        style="padding-right: 2.5rem;"
      >
      <!-- also start closed -->
      <i
        id="togglePasswordConfirm"
        class="fa fa-eye-slash"
        style="
          position: absolute;
          top: 50%;
          right: 1rem;
          transform: translateY(-50%);
          cursor: pointer;
        "
      ></i>
    </div>
  </div>
</div>


            {{-- Submit --}}
            <div class="row mb-0">
              <div class="col-md-6 offset-md-4">
                <v-btn type="submit" color="error">
                  {{ __('Reset Password') }}
                </v-btn>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- FontAwesome (put this in your <head> if not already): --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="..." crossorigin="anonymous" /> --}}

{{-- Inline script so it always runs after the HTML above --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Main password
  const pw       = document.getElementById('password');
  const togglePw = document.getElementById('togglePassword');
  togglePw.addEventListener('click', () => {
    if (pw.type === 'password') {
      // show password + switch to open eye
      pw.type = 'text';
      togglePw.classList.remove('fa-eye-slash');
      togglePw.classList.add('fa-eye');
    } else {
      // hide password + switch to closed eye
      pw.type = 'password';
      togglePw.classList.remove('fa-eye');
      togglePw.classList.add('fa-eye-slash');
    }
  });

  // Confirm password
  const pwc       = document.getElementById('password-confirm');
  const togglePwc = document.getElementById('togglePasswordConfirm');
  togglePwc.addEventListener('click', () => {
    if (pwc.type === 'password') {
      pwc.type = 'text';
      togglePwc.classList.remove('fa-eye-slash');
      togglePwc.classList.add('fa-eye');
    } else {
      pwc.type = 'password';
      togglePwc.classList.remove('fa-eye');
      togglePwc.classList.add('fa-eye-slash');
    }
  });
});
</script>

@endsection
