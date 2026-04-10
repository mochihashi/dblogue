@extends('layouts.page')

@section('title')
{{ lang('table list') }}
@endsection

@section('buttons')
@include('components.inputs.text-search')
@endsection

@section('form')
  <form name="mainform" action="{{ route("table.list") }}" method="post">
  @include('components.list.list-sort')
@endsection

@section('cards')
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
		@include('components.inputs.tab', ['field'=>'schema', 'mapText'=>env('DB_SCHEMA_LIST'), 'onclick'=>"setValue('$modal', 'search', '')"])
      </div>
        @component('components.list.table', ['maxHeight' => 410, 'inCard'=>true])
          @slot('thead')
            <tr>
              <th>@include('components.list.list-sort-th', ['name'=>lang('table name'), 'column'=>'TABLE_NAME', 'defaultOrder'=>'asc'])</th>
              <th>@include('components.list.list-sort-th', ['name'=>lang('row count'), 'column'=>'TABLE_ROWS', 'defaultOrder'=>'desc'])</th>
              <th></th>
            </tr>
          @endslot
          @foreach ($list as $row)
            <tr>
              <td>{{ $row['TABLE_NAME'] }}</td>
              <td>{{ number_format($row['TABLE_ROWS']) }}</td>
              <td>
                <button type="button" class="btn btn-outline-info" onclick="modalOpen('{{ route("table.index", ['schema'=>$schema, 'table' => $row['TABLE_NAME']]) }}')">
              	  <i data-feather="database" class="icon"></i> {{ __('data') }}
            	</button>
              </td>
            </tr>
          @endforeach
        @endcomponent
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        @include('components.inputs.tab', ['field'=>'erd_type', 'mapText'=>'cola,concentric,random,cose'])
      </div>
      <div class="card-body">
        @include('components.charts.cytoscape', ['id'=>'erd', 'nodes'=>$nodes, 'edges'=>$edges, 'height'=>375
        , 'onclick' => "setValue('$modal', 'search', id)", 'type'=>@$form['erd_type'] ])
      </div>
    </div>
  </div>
</div>
@endsection
