@php
	$layout = 'layouts.app';
	if($modal) $layout = 'layouts.app-modal';
@endphp

@extends($layout)

@section('content')

<div class="empty">
	<div class="empty-header"><i data-feather="alert-triangle" class="empty-icon"></i></div>
    <p class="empty-title">{{ __('messages.error.expired') }}</p>
    <p class="empty-subtitle text-muted">{{ __('messages.please.login') }}</p>
    <div class="empty-action">
    <a href="{{ route("login") }}" class="btn btn-primary">{{ __('login') }}</a>
    </div>
</div>

@endsection
