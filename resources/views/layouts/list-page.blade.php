@extends('layouts.page')

@section('title')
@yield('title')
@endsection

@if (View::hasSection('buttons'))
@section('buttons')
@yield('buttons')
@endsection
@endif

@section('form')
  <form name="mainform" action="{{ route("$control.list") }}" method="post">
@endsection

@section('cards')
@if (View::hasSection('criteria'))
  <div class="row">
  <div class="col-md-3">
    <div class="row">
      <div class="col-xl-12">
        <div style="max-height:400px;overflow-y:auto;overflow-x:hidden;">
          @yield('criteria')
        </div>
        <div class="mt-3">
          <button type="submit" class="btn btn-primary w-100">
            <i data-feather="search" class="icon"></i> {{ __('search') }}
          </button>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-9">
    @yield('table')
  </div>
  </div>
@else
  <div class="col-12">
    @yield('table')
  </div>
@endif
@endsection
