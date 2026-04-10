@php
	$current = 'table';
	if($control == 'user') $current = 'setting';
@endphp

@component('components.nav.nav')
    @include('components.nav.nav-item', ['current' => $current, 'item' => 'table', 'title' => lang('table'), 'href' => route('table.index'), 'icon' => 'table'])
    @component('components.nav.nav-dropdown', ['current' => $current, 'item' => 'setting', 'title' => lang('setting'), 'icon' => 'settings'])
      @include('components.nav.nav-menu', ['title' => lang('user'), 'href' => route('user.index')])
	@endcomponent
@endcomponent
