@php
    $sortColumn = @$form['_list_sort_column'];
    $sortOrder = @$form['_list_sort_order'];
    $toOrder = @$defaultOrder ?? 'asc';
    if($column == $sortColumn) {
    	$toOrder = ($sortOrder == 'desc' ? 'asc' : 'desc');
    }
@endphp
<a href="javascript:void(0)" onclick="setValue('{{$modal}}', '_list_sort_column', '{{ $column }}', false); setValue('{{$modal}}', '_list_sort_order', '{{ $toOrder }}', true)">
{{ $name }}
@if($column == $sortColumn)
  @if($sortOrder == 'desc')
    <i data-feather="chevron-down" class="icon"></i>
  @else
    <i data-feather="chevron-up" class="icon"></i>
  @endif
@endif
</a>