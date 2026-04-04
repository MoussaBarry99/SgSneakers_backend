<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title')</title>
</head>

<body>

<nav class="bg-gray-900 p-4 flex justify-between items-center">

    <!-- Home -->
    <ul>
        <li>
            <a href="/" class="text-white hover:text-gray-300">
                <box-icon name='home' type='solid' color='white'></box-icon>
            </a>
        </li>
    </ul>

    <ul class="flex space-x-4 items-center">

        @auth
        <!-- Logout -->
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-white hover:text-gray-300">
                    <box-icon name='log-out' color='white'></box-icon>
                </button>
            </form>
        </li>
        @endauth

        @guest
        <!-- Login -->
        <li>
            <a href="{{ route('login') }}" class="text-white hover:text-gray-300">
                <box-icon type='solid' name='user-circle' color='white'></box-icon>
            </a>
        </li>
        @endguest

    </ul>

</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>