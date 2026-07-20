<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','Home')</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
</head>
<body>

<div id="cur"></div>
<div id="cur-ring"></div>

@include('frontend.components.navbar')
@yield('content')
@include('frontend.components.footer')


 


<script src="{{ url('assets/js/main.js') }}"></script>

</body>
</html>