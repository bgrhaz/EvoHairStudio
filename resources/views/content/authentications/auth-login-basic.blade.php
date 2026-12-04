@extends('layouts/blankLayout')

@section('title', 'Login Basic - Pages')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6 mx-4">
        <!-- Login -->
        <div class="card p-sm-7 p-2">
          <!-- Logo -->
          <div class="app-brand justify-content-center mt-5">
            <a href="{{ url('/') }}" class="app-brand-link gap-3">
              <span class="app-brand-logo demo">@include('_partials.macros')</span>
              {{-- <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span> --}}
            </a>
          </div>
          <!-- /Logo -->

          <div class="card-body mt-1">
            <h4 class="mb-1">Selamat Datang!👋🏻</h4>
            <p class="mb-5">Silakan masuk untuk memulai pengalaman yang luar biasa</p>

            <form id="formAuthentication" class="mb-5" action="{{ route('auth-login-user') }}" method="POST">
              @csrf

              <div class="form-floating form-floating-outline mb-5 form-control-validation">
                <input type="text" class="form-control" id="email" name="email" placeholder=" " autofocus />
                <label for="email">Email</label>
              </div>

              <div class="mb-5">
                <div class="form-password-toggle form-control-validation">
                  <div class="input-group input-group-merge">
                    <div class="form-floating form-floating-outline">
                      <input type="password" id="password" class="form-control" name="password" placeholder=" "
                        aria-describedby="password" />
                      <label for="password">Kata Sandi</label>
                    </div>
                    <span class="input-group-text cursor-pointer"><i
                        class="icon-base ri ri-eye-off-line icon-20px"></i></span>
                  </div>
                  @error('email')
                    <div style="color: red; font-size: 14px;">
                      {{ $message }}
                    </div>
                  @enderror
                </div>
              </div>

              <div class="mb-5 pb-2 d-flex justify-content-between pt-2 align-items-center">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="remember-me" />
                  <label class="form-check-label" for="remember-me"> Ingat Saya </label>
                </div>
                {{-- <a href="{{ url('auth/forgot-password-basic') }}" class="float-end mb-1">
                  <span>Lupa Kata Sandi ?</span>
                </a> --}}
              </div>
              <div class="mb-5">
                <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
              </div>
            </form>

            <p class="text-center mb-5">
              <span>Belum memiliki akun?</span>
              <a href="{{ route('auth-register-basic') }}">
                <span>Buat AKun</span>
              </a>
            </p>
          </div>
        </div>
        <!-- /Login -->
      </div>
    </div>
  </div>
@endsection
