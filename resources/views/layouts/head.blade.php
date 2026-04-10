<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('/shared/tabler/css/tabler.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}?v={{ filemtime('css/app.css') }}" />
    <script src="{{ asset('/shared/tabler/js/tabler.min.js') }}"></script>
    <script src="{{ asset('/shared/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('/shared/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/shared/feather/feather.min.js') }}"></script>
    <script src="{{ asset('/shared/litepicker/litepicker.js') }}"></script>
    <script src="{{ asset('/shared/cytoscape/cytoscape.min.js') }}"></script>
    <script src="{{ asset('/shared/cytoscape/cola.min.js') }}"></script>
    <script src="{{ asset('/shared/cytoscape/cytoscape-cola.js') }}"></script>
    <script src="{{ asset('/js/control.js') }}?v={{ filemtime('js/control.js') }}"></script>
</head>
