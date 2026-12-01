<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top px-3">
        <div class="navbar-nav">
            <a class="nav-link {{request()->routeIs('hm')?'active ':''}}" href="{{route('hm')}}">Home</a>
            <a class="nav-link {{request()->routeIs('abt')?'active ':''}}" href="{{route('abt')}}">About-Us</a>
            <a class="nav-link {{request()->routeIs('user')?'active ':''}}" href="{{route('user')}}">Users</a>
            <a class="nav-link {{request()->routeIs('prod')?'active ':''}}" href="{{route('prod')}}">Products</a>
        </div>
    </nav>
</body>
</html>
