<label class="form-check @isset($inline) form-check-inline @endisset @isset($toggle) form-switch @endisset">
  <input class="form-check-input" type="{{ (@$readOnly || @$disabled) ? "radio" : "checkbox" }}" name="{{$field}}" value="{{ $value }}" @if(@$form[$field] == $value) checked @endif>
  @if(@$label) <span class="form-check-label">{{ $label }}</span> @endif
</label>