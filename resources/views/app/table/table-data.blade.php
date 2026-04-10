@extends('layouts.list')

@section('title')
{{ $table }}
@endsection

@section('buttons')
@endsection

@section('criteria')
	@include('components.inputs.hidden', ['field' => 'schema'])
	@include('components.inputs.hidden', ['field' => 'table'])
	@isset($columns['id'])
        @component('components.fields.field-search', ['title' => 'id'])
		  <div class="row g-2">
            <div class="col">@include('components.inputs.text', ['field' => 'id_from', 'maxlength'=>10])</div>
		    <div class="col-auto"><div class="form-control-plaintext">〜</div></div>
            <div class="col">@include('components.inputs.text', ['field' => 'id_to', 'maxlength'=>10])</div>
          </div>
        @endcomponent
	@endisset
	@isset($columns['name'])
        @component('components.fields.field-search', ['title' => 'name'])
          @include('components.inputs.text', ['field' => 'name'])
        @endcomponent
	@endisset
	@foreach($columns as $column => $type)
	  @if($column != 'id' && $column != 'name')
	    @isset($id2tables[$column])
          @component('components.fields.field-search', ['title' => $column])
            @include('components.fields.open-select', ['field' => $column, 'name' => $column . '_name', 'url' => route("table.index", ['schema'=>$schema, 'table'=>$id2tables[$column]])])
          @endcomponent
	    @else
	      @component('components.fields.field-search', ['title' => $column])
	        @if($type == 'date' || $type == 'datetime' || $type == 'timestamp')
              @include('components.inputs.date', ['field' => $column . '_from'])
			  <div class="row g-2">
			    <div class="col-auto"><div class="form-control-plaintext">〜</div></div>
                <div class="col">@include('components.inputs.date', ['field' => $column . '_to'])</div>
              </div>
            @elseif(substr($type, -3) == 'int' || $type == 'float' || $type == 'double')
			  <div class="row g-2">
                <div class="col">@include('components.inputs.text', ['field' => $column . '_from', 'maxlength'=>10])</div>
			    <div class="col-auto"><div class="form-control-plaintext">〜</div></div>
                <div class="col">@include('components.inputs.text', ['field' => $column . '_to', 'maxlength'=>10])</div>
              </div>
	        @else
              @include('components.inputs.text', ['field' => $column])
            @endif
          @endcomponent
	    @endisset
      @endif
    @endforeach
@endsection

@section('thead')
<tr>
  @isset($columns['id'])
    <th>@include('components.list.list-sort-th', ['name'=>'id', 'column'=>'id', 'defaultOrder'=>'desc'])</th>
    <th></th>
    @if($select) <th></th> @endif
  @endisset
  @isset($columns['name'])
    <th>@include('components.list.list-sort-th', ['name'=>'name', 'column'=>'name', 'defaultOrder'=>'asc'])</th>
  @endisset
  @foreach($columns as $column => $type)
    @if($column != 'id' && $column != 'name')
      <th>@include('components.list.list-sort-th', ['name'=>$column, 'column'=>$column, 'defaultOrder'=>'asc'])</th>
    @endif
  @endforeach
</tr>
@endsection

@section('tbody')
@foreach ($list as $row)
<tr>
  @isset($columns['id'])
    <td>{{ $row['id'] }}</td>
    <td>
      <button type="button" class="btn" onclick="modalOpen('{{ route("table.show", ['id'=>$row['id'], 'schema'=>$schema, 'table'=>$table]) }}', this.form)">
  		<i data-feather="info" class="icon"></i> {{ __('show') }}
	  </button>
    </td>
    @if($select)
      <td><a href="javascript:modalSelect('{{ $modal }}', '{{ $row['id'] }}')" class="btn btn-outline-primary">{{ lang('select')}}</a></td>
    @endif
  @endisset
  @isset($columns['name'])
    <td>{{ $row['name'] }}</td>
  @endisset
  @foreach($columns as $column => $type)
    @if($column != 'id' && $column != 'name')
      <td>
        @if($row[$column] && @$id2tables[$column])
    	  <a href="javascript:void(0)" onclick="modalOpen('{{ route("table.show", ['id'=>$row[$column], 'schema'=>$schema, 'table'=>$id2tables[$column]]) }}')">
    	    [{{ $row[$column] }}] @isset($form[$column . '_map']) {{ @$form[$column . '_map'][$row[$column]] }} @endisset
    	  </a>
    	@elseif($type == 'timestamp')
    	  {{ !$row[$column] ? '' : date('Y-m-d H:i:s', strtotime($row[$column])) }}
        @else
          {{ substr_if_overflow($row[$column], 256) }}
        @endif
      </td>
    @endif
  @endforeach
</tr>
@endforeach
@endsection
