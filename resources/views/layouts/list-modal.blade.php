@extends('layouts.app-modal')

@section('content')
<div class="modal-content">
<form action="{{ route("$control.list") }}" method="post">
@csrf
@include('components.inputs.hidden', ['field' => '_modal'])
@include('components.inputs.hidden', ['field' => '_select'])

  <div class="modal-header">
    <h5 class="modal-title">@yield('title')</h5>
    <div class="btn-list">
      @yield('buttons')
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  </div>
  <div class="modal-body">

@if (View::hasSection('criteria'))
    <div class="row">
        <div class="col-md-3">
            <div class="row"><div class="col-xl-12">
              <div style="max-height:450px;overflow-y:auto;overflow-x:hidden;">
                @yield('criteria')
              </div>
              <div class="mt-3">
                  <button type="submit" class="btn btn-primary w-100">
                    <i data-feather="search" class="icon"></i> {{ __('search') }}
                  </button>
              </div>
            </div></div>
        </div>
        <div class="col-md-9">
        @yield('table')
        </div>
    </div>
@else
  <div class="col-12">
    @if($select == '2')
      <div class="mb-3">
        <button type="button" class="btn btn-primary" onclick="modalSelectMulti('{{$modal}}', '{{ __('messages.select.no_selected') }}')">{{ __('messages.select.select_checked') }}</button>
      </div>
    @endif
    @yield('table')
  </div>
@endif

  </div>
</form>
</div>
@endsection
