<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Welcome to My Laravel Website</h1>
    <p>This is the home page of our sample laravel website.</p>
     
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('contactus') }}">Contact</a>
    <a href="{{ route('login') }}">Login</a>
    
    
    
</body>
</html>