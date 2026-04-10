@extends('layouts.page')

@section('title')
@yield('title')
@endsection

@section('buttons')
@endsection

@section('cards')
<div class="col-lg-8">
<form name="mainform" action="{{ route("$control.$next") }}" method="post" class="card">
@csrf
@include('components.inputs.hidden', ['field' => 'id'])
  <div class="card-header">
    <h4>@yield('header-title')</h4>
    <div class="card-actions btn-list">
      @yield('header-buttons')
    </div>
  </div>
  <div class="card-body">
    @yield('fields')
  </div>
  <div class="card-footer text-end">
    <div class="d-flex">
      @yield('footer-buttons')
    </div>
  </div>
</form>
</div>
@endsection
