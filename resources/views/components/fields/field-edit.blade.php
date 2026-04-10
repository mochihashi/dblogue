<div class="row mb-3">
  <label @isset($field) for="{{$field}}" @endisset class="col-md-4 col-form-label text-md-end @isset($attr){!! $attr !!}@endisset">{{ $title }}</label>
  <div class="col-md-8">
    {{ $slot }}
    @isset($field)
    @error($field)
    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
    @endisset
  </div>
</div>
