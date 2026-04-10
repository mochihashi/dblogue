@if(!@$inCard)<div class="card">@endif
  <div class="table-responsive overflow-y" style="max-height:{{ $maxHeight ?? 450 }}px;">
    <table class="table table-vcenter card-table">
      <thead class="sticky-top">
        {{ $thead }}
      </thead>
      <tbody>
        {{ $slot }}
      </tbody>
    </table>
  </div>
@if(!@$inCard)</div>@endif
