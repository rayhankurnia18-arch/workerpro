<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WorkerPro Auth')</title>
    <link rel="stylesheet" href="{{ asset('css/workerpro.css') }}">
</head>
<body>
@if(session('success'))<div class="flash success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="flash error">{{ $errors->first() }}</div>@endif
@yield('content')
<script src="{{ asset('js/workerpro.js') }}"></script>
</body>
</html>
