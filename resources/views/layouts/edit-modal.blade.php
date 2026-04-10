@extends('layouts.app-modal')

@section('content')
<div class="modal-content">
<form action="{{ route("$control.$next") }}" method="post" prevent-submit="true">
@csrf
@include('components.inputs.hidden', ['field' => 'id'])
@include('components.inputs.hidden', ['field' => '_modal'])
  <div class="modal-header">
    <h5 class="modal-title">@yield('header-title')</h5>
    <div class="btn-list">
    @yield('header-buttons')
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  </div>
  <div class="modal-body">
    @yield('fields')
  </div>
  <div class="modal-footer">
    @yield('footer-buttons')
  </div>
</form>
</div>
@endsection
