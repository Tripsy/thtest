<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $meta_title }}</title>
    <link rel="stylesheet" href="/css/global.css">
    <script src="/js/scripts.js"></script>
    @stack('header_extra')
</head>
<body>
@include('header')

@yield('content')

@include('footer')

@stack('body_extra')
</body>
</html>
