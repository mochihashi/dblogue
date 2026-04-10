<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')
<body data-bs-theme="dark">
    <div id="app" class="page">
    	<div class="sticky-top">
            <header class="navbar navbar-expand-md d-print-none">
                <div class="container-xl">
                    @include('app.logo')
                    @auth
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        @include('layouts.nav-auth')
                    </div>
                    @endauth
                </div>
            </header>
            @auth
        		@include('app.nav')
        	@endauth
    	</div>
    	@yield('content')
        @include('layouts.footer')
        @include('layouts.modal-templates')
    </div>
</body>
<script>feather.replace();</script>
</html>
