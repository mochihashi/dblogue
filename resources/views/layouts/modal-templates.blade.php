<div class="modal modal-blur fade" id="modal-confirm" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-body">
        <div name="message">Are you sure?</div>
      </div>
      <div class="modal-footer">
        <button name="cancel" type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">{{ __('cancel') }}</button>
        <button name="ok" type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ __('ok') }}</button>
      </div>
    </div>
  </div>
</div>
<div class="modal modal-blur fade" id="modal-success" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-success"></div>
      <div class="modal-body text-center py-4">
        <i data-feather="check-circle" class="icon mb-2 text-green icon-lg" width="24" height="24"></i>
        <div name="message">Successfully finished</div>
      </div>
      <div class="modal-footer">
        <button name="ok" type="button" class="btn btn-success" data-bs-dismiss="modal">{{ __('ok') }}</button>
      </div>
    </div>
  </div>
</div>
<div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <div class="modal-body text-center py-4">
        <i data-feather="alert-triangle" class="icon mb-2 text-danger icon-lg" width="24" height="24"></i>
        <div name="message">Are you sure?</div>
      </div>
      <div class="modal-footer">
        <button name="cancel" type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">{{ __('cancel') }}</button>
        <button name="ok" type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __('ok') }}</button>
      </div>
    </div>
  </div>
</div>
<div class="modal modal-blur fade" id="modal-load" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center py-4">
        <div class="text-muted mb-3">{{ __('loading') }}...</div>
        <div class="progress progress-sm">
          <div class="progress-bar progress-bar-indeterminate"></div>
        </div>
      </div>
    </div>
  </div>
</div>
@include('layouts.success-message')
