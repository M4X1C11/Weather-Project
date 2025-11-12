<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Dobrodošli na moju početnu stranicu!</h1>
    <nav>
        <a href="{{ url('/') }}">Dashboard</a> |
        <a href="{{ url('/about') }}">About</a> |
        <a href="{{ url('/shop') }}">Shop</a> |
        <a href="{{ url('/contact') }}">Contact</a>
           <a href="{{ url('/prognoza') }}">Prognoza</a>
    </nav>
    <p>Ovo je početna stranica mog prvog domaćeg projekta.</p>
</body>
</html>
