@extends('layouts.app')

@section('content')
@if (View::hasSection('form'))
  @yield('form')
  @csrf
@endif
<div class="page-wrapper">
  <div class="page-header d-print-none">
    <div class="container-xl">
    @if (View::hasSection('buttons'))
      <div class="row g-2 align-items-center">
        <div class="col">
          <h2 class="page-title">@yield('title')</h2>
        </div>
        <div class="col-auto ms-auto d-print-none">
          <div class="d-flex">
            @yield('buttons')
          </div>
        </div>
      </div>
    @else
      <h2 class="page-title">@yield('title')</h2>
    @endif
    </div>
  </div>
  <div class="page-body">
    <div class="container-xl">
      <div class="row row-deck row-cards">
        @yield('cards')
      </div>
    </div>
  </div>
</div>
@if (View::hasSection('form'))
  </form>
@endif
@endsection
