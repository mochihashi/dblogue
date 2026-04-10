<button type="button" class="btn btn-outline-danger" onclick="showAlert('{{ __("messages.confirm.delete") }}', function(){formSubmit('{{$modal}}','{{ route("$control.delete") }}')})">
  <i data-feather="trash" class="icon"></i> {{ __('delete') }}
</button>