@extends('layouts.edit')

@section('title')
{{ $table }}
@endsection

@section('fields')
	@if(@$form['id'] && @$children)
	<div class="row mb-3">
	  <div class="btn-list">
		@foreach($children as $child)
			<button type="button" class="btn" onclick="modalOpen('{{ route("table.index", [$childColumn =>$form['id'], 'schema'=>$schema, 'table'=>$child]) }}')">
              {{ $child }}
            </button>
		@endforeach
	  </div>
	</div>
	@endif
	
	@include('components.inputs.hidden', ['field' => 'schema'])
	@include('components.inputs.hidden', ['field' => 'table'])
	
	@isset($columns['id'])
        @component('components.fields.field-edit', ['title' => 'id', 'field' => 'id'])
          @include('components.inputs.text', ['field' => 'id'])
        @endcomponent
	@endisset
    
	@isset($columns['name'])
        @component('components.fields.field-edit', ['title' => 'name', 'field' => 'name'])
          @include('components.inputs.text', ['field' => 'name'])
        @endcomponent
	@endisset
    
	@foreach($columns as $column => $type)
	  @if($column != 'id' && $column != 'name')
        @component('components.fields.field-edit', ['title' => $column, 'field' => $column])
          @if(!@$form[$column])
	      @elseif(@$id2tables[$column])
        	<div class="form-control-plaintext">
        	  <a href="javascript:void(0)" onclick="modalOpen('{{ route("table.show", ['id'=>$form[$column], 'schema'=>$schema, 'table'=>$id2tables[$column]]) }}')">
        	    [{{ $form[$column] }}] {{ @$form[$column . '_name'] }}
        	  </a>
        	</div>
			@include('components.inputs.hidden', ['field' => $column])
		  @elseif($type == 'timestamp')
		    <div class="form-control-plaintext">{{ date('Y-m-d H:i:s', strtotime($form[$column])) }}</div>
          @else
          	@include('components.inputs.text', ['field' => $column])
	      @endif
        @endcomponent
      @endif
    @endforeach
@endsection
