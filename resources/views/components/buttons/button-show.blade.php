<button type="button" class="btn" onclick="modalOpen('{{ route("$control.show", ['id'=>$id]) }}', this.form)">
  <i data-feather="info" class="icon"></i> {{ __('show') }}
</button>