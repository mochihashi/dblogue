@extends('layouts.app')

@section('content')
<div class="container container-tight py-4 w-100">

<script src="{{ asset('/js/smoke-effect.js') }}"></script>
<canvas id="bg-canvas" style="width:100%;height:100%;position:absolute;top:0;left:0;"></canvas>
<script>
setTimeout(function(){
    $('html').addClass('h-100');
    $('body').addClass('h-100');
    $('.navbar').css('background-color', 'rgba(24, 36, 51, .8)');
    $('.footer').addClass('sticky-bottom');
    smokeEffect('bg-canvas');
}, 0);
</script>

<div class="card card-md" style="background-color:rgba(24, 36, 51, .8);">
  <div class="card-header">{{ __('login') }}</div>
  <div class="card-body">
    <form method="POST" action="{{ route('login') }}">
    @csrf
      <div class="mb-3">
        <label class="form-label">{{ __('email') }}</label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="your@email.com" required autocomplete="email" autofocus>
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
      </div>
      <div class="mb-2">
        <label class="form-label">{{ __('password') }}</label>
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
        @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
      </div>
      <div class="mb-2">
        <label class="form-check">
          <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
          <span class="form-check-label" for="remember">{{ __('messages.login.remember_me') }}</span>
        </label>
      </div>
      <div class="form-footer">
        <button type="submit" class="btn btn-primary w-100">{{ __('login') }}</button>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
