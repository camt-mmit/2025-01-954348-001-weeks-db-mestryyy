<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie-edge">
    <title>Week-02 : @yield('title')</title>
</head>
<body>
    <header>
        <h1>@yield('title')</h1>
        <nav>
            <a href="/home">Home</a>
            <a href="/friends">Friends</a>
            <a href="/schedule">Schedule</a>
            <a href="/about-me">About Me</a>
        </nav>
    </header>
    
    <div class="app-content">
        @yield('content')
    </div>

    <footer>
        Created by Jirat Jirobhasboriboon, Student ID: 662110021
    </footer>
</body>
</html>