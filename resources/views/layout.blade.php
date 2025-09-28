<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users</title>

    @stack('header_extra')
</head>
<body>
@include('layouts.header')

@yield('content')

@include('layouts.footer')

@stack('body_extra')
</body>
</html>
