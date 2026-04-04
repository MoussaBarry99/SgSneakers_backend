<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Welcome to SgSneakers</title>
</head>
<body>
    <h1>Welcome, {{ $user['name'] }}!</h1>
    <p>Thank you for signing up with us.</p>
    <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Click here to login</a>
</body>
</html>