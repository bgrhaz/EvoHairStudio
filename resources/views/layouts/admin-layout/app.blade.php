@isset($pageConfigs)
  {!! Helper::updatePageConfig($pageConfigs) !!}
@endisset

@extends('layouts/commonMaster')

@php
  $contentNavbar = $contentNavbar ?? true;
  $containerNav = $containerNav ?? 'container-xxl';
  $isNavbar = $isNavbar ?? true;
  $isMenu = $isMenu ?? true;
  $isFlex = $isFlex ?? false;
  $isFooter = $isFooter ?? true;
  $customizerHidden = $customizerHidden ?? '';

  $navbarDetached = 'navbar-detached';
  $menuFixed = isset($configData['menuFixed']) ? $configData['menuFixed'] : '';

  if (isset($navbarType)) {
      $configData['navbarType'] = $navbarType;
  }

  $navbarType = isset($configData['navbarType']) ? $configData['navbarType'] : '';
  $footerFixed = isset($configData['footerFixed']) ? $configData['footerFixed'] : '';
  $menuCollapsed = isset($configData['menuCollapsed']) ? $configData['menuCollapsed'] : '';

  $container = 'container-xxl';
@endphp

@section('theme-css')
  @vite(['resources/css/panel.css'])
@endsection

@section('layoutContent')
  <div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">

    <div class="layout-container">

      {{-- SIDEBAR --}}
      @if ($isMenu)
        @include('layouts/sections/menu/verticalMenu')
      @endif

      {{-- LAYOUT PAGE --}}
      <div class="layout-page">

        {{-- NAVBAR --}}
        @if ($isNavbar)
          @include('layouts/admin-layout/navbar')
        @endif

        {{-- CONTENT WRAPPER --}}
        <div class="content-wrapper">

          {{-- MAIN CONTENT --}}
          @if ($isFlex)
            <div class="{{ $container }} d-flex align-items-stretch flex-grow-1 p-0">
            @else
              <div class="{{ $container }} flex-grow-1 container-p-y">
          @endif

          @yield('content')

        </div>
        {{-- END MAIN CONTENT --}}

        {{-- FOOTER --}}
        @if ($isFooter)
          @include('layouts/sections/footer/footer')
        @endif

        <div class="content-backdrop fade"></div>

      </div>
      {{-- END CONTENT WRAPPER --}}

    </div>
    {{-- END LAYOUT PAGE --}}

  </div>
  {{-- END LAYOUT CONTAINER --}}

  @if ($isMenu)
    <div class="layout-overlay layout-menu-toggle"></div>
  @endif

  <div class="drag-target"></div>

  </div>
  {{-- END LAYOUT WRAPPER --}}
@endsection
