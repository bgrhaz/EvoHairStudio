@isset($pageConfigs)
  {!! Helper::updatePageConfig($pageConfigs) !!}
@endisset

@extends('layouts/commonMaster')

@php
  /* Display elements */
  $contentNavbar = $contentNavbar ?? true;
  $containerNav = $containerNav ?? 'container-fluid';
  $isNavbar = $isNavbar ?? true;
  $isMenu = $isMenu ?? false;
  $isFlex = $isFlex ?? false;

  // Footer bawaan dinonaktifkan karena menggunakan footer custom
  $isFooter = false;

  $customizerHidden = $customizerHidden ?? '';

  /* HTML Classes */
  $navbarDetached = 'navbar-detached';
  $menuFixed = isset($configData['menuFixed']) ? $configData['menuFixed'] : '';

  if (isset($navbarType)) {
      $configData['navbarType'] = $navbarType;
  }

  $navbarType = isset($configData['navbarType']) ? $configData['navbarType'] : '';
  $footerFixed = isset($configData['footerFixed']) ? $configData['footerFixed'] : '';
  $menuCollapsed = isset($configData['menuCollapsed']) ? $configData['menuCollapsed'] : '';

@endphp

@section('theme-css')
  @vite(['resources/css/pelanggan.css'])
@endsection

@section('layoutContent')
  {{-- NAVBAR --}}
  @if ($isNavbar)
    @include('layouts/pelanggan-layout/navbar')
  @endif

  {{-- MAIN LAYOUT --}}
  <div class="layout-wrapper layout-content-navbar layout-without-menu">

    <div class="layout-container">

      <div class="layout-page">

        <div class="content-wrapper customer-content-wrapper">

          {{-- CONTENT --}}
          <main class="customer-fullpage">
            @yield('content')
          </main>

          {{-- CUSTOM FOOTER --}}
          <footer class="landing-footer" id="kontak">

            <div class="footer-top">
              <div>
                <img src="{{ asset('assets/landing/logo-white.png') }}" alt="Logo Dimensi Evo">
                <strong>DIMENSI EVO HAIR STUDIO</strong>
                <p>Look good. Feel confident.</p>
              </div>

              <div class="footer-description">
                Professional Barbershop Experience
              </div>
            </div>

            <div class="footer-bottom">
              <span>© {{ date('Y') }} DIMENSI EVO HAIR STUDIO</span>
              <span>All Rights Reserved.</span>
            </div>

          </footer>

        </div>

      </div>

    </div>

    <div class="drag-target"></div>

  </div>

  <script src="{{ asset('js/navbar.js') }}" defer></script>
@endsection
