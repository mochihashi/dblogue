<div id="{{$id}}"></div>
<script>
document.addEventListener("DOMContentLoaded", function () {
window.ApexCharts && (new ApexCharts(document.getElementById('{{$id}}'), {
	chart: {
		type: "bar",
		fontFamily: 'inherit',
		height: {{ @$height ?? 200 }},
		parentHeightOffset: 0,
		toolbar: {
			show: false,
		},
		animations: {
			enabled: false
		},
	},
	plotOptions: {
		bar: {
			columnWidth: '50%',
		}
	},
	dataLabels: {
		enabled: false,
	},
	dataLabels: {
		enabled: false,
	},
	fill: {
		opacity: 1,
	},
	series: [{
		name: "{{ $name }}",
		data: [ @foreach($list as $row) {{ $row[$column] ?? 0 }} @if(!$loop->last),@endif @endforeach
		]
	}],
	labels: [
		@foreach($list as $row) '{{ $row['date'] }}'@if(!$loop->last),@endif @endforeach
	],
	tooltip: {
		theme: 'dark'
	},
	grid: {
		padding: {
			top: -20,
			right: 0,
			left: -4,
			bottom: -4
		},
		borderColor: '#1f2e41', /*tblr-border-color*/
		strokeDashArray: 4,
	},
	xaxis: {
		labels: {
			padding: 0,
		},
		tooltip: {
			enabled: false
		},
		axisBorder: {
			show: true,
		},
		type: 'date',
	},
	yaxis: {
		labels: {
			padding: 4
		},
		min: 0,
	},
	colors: ['{{ @$color ?? config("color.primary") }}'],
	legend: {
		show: false,
	},
})).render();
});
</script>
