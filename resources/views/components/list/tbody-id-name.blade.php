@if($select == '2') <th>@include('components.inputs.checkbox', ['field' => '_select_rows', 'value' => $row['id']])</th> @endif
<td>{{ $row['id'] }}</td>
@if(!@$disableShow) <td>@include('components.buttons.button-show', ['id'=>$row['id']])</td> @endif
@if($select)
  <td><a href="javascript:modalSelect('{{ $modal }}', '{{ $row['id'] }}')" class="btn btn-outline-primary">{{ lang('select')}}</a></td>
@endif
<td>{{ $row['name'] }}</td>