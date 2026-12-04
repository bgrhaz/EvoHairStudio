@php
  $width = $width ?? '90';
  $height = $height ?? '68';
@endphp

<div class="">
  <img src="{{ asset('assets/json/img/logo.png') }}" alt="Logo" width="{{ $width }}"
    height="{{ $height }}">
</div>
