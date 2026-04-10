<div class="modal-content">
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  <div class="modal-status bg-success"></div>
  <div class="modal-body text-center py-4">
    <i data-feather="check-circle" class="icon mb-2 text-green icon-lg" width="24" height="24"></i>
    <div name="message">{{ __("messages.success.$success") }}</div>
  </div>
  <div class="modal-footer">
    <button name="ok" type="button" class="btn btn-success w-100" data-bs-dismiss="modal" onclick="modalCallback('{{ $modal }}')">{{ __('ok') }}</button>
  </div>
</div>
<script>feather.replace();</script>
