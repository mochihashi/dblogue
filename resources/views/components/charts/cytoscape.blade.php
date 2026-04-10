<div id="{{ $id }}" style="height:{{ $height }}px;"></div>
<script>
var cy_{{ $id }} = cytoscape({
  container: document.getElementById('{{ $id }}'),
  elements: [
  @php
    $colors = [config('color.primary'), config('color.secondary'), config('color.success'), config('color.info')];
    $colorIdx = 0;
  @endphp
  @foreach($nodes as $node)
    { data: { id: '{{ $node }}', color: '{{ $colors[$colorIdx++ % 4] }}' } },
  @endforeach
  @foreach($edges as $edge)
    { data: { id: '{{ $edge[0] }}-{{ $edge[1] }}', source: '{{ $edge[0] }}', target: '{{ $edge[1] }}', color: '{{ $colors[$colorIdx++ % 4] }}' } },
  @endforeach
  ],
  style: [
    {
      selector: 'node',
      style: {
        'background-color': 'data(color)',
        'background-opacity': .8,
        'shape': 'round-rectangle',
        'color': '#fff',
        'width': 50,
        'height': 10,
        'font-size': '6px',
        'label': 'data(id)',
        "text-valign": "center",
        "text-halign": "center"
      }
    },
    {
      selector: 'edge',
      style: {
        'width': 0.5,
        'line-color': 'data(color)',
        'target-arrow-color': 'data(color)',
        'target-arrow-shape': 'chevron',
        'arrow-scale': 0.5,
        'curve-style': 'bezier'
      }
    }
  ],
  layout: {
    name: '{{ @$type ?? 'cola' }}' /* cose, random, concentric, cola */
    @if(@$type == 'concentric') , levelWidth: function( nodes ){ return 3; } @endif
  }
});
@isset($onclick)
cy_{{ $id }}.nodes().on('click', function(e){
    var node = e.target;
    (function(id){ {!! $onclick !!} })(node.id());
});
@endisset
</script>