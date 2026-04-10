@extends('layouts.list')

@section('title')
{{ __('user') }}
@endsection

@section('buttons')
@include('components.inputs.text-search')
@include('components.buttons.button-create')
@endsection

@section('thead')
<tr>
  @include('components.list.thead-id-name', ['table' => 'user'])
  <th>{{ lang('email') }}</th>
  <th>{{ lang('remarks') }}</th>
</tr>
@endsection

@section('tbody')
@foreach ($list as $row)
<tr>
  @include('components.list.tbody-id-name', ['row' => $row])
  <td class="text-muted" >{{ $row['email'] }}</td>
  <td>{{ $row['remarks'] }}</td>
</tr>
@endforeach
@endsection
