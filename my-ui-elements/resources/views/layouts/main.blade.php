<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/common.css') }}" />

    <title>UI Elements - {{ $title }}</title>
</head>

<body>
    <header id="app-cmp-main-header">
        <h1>UI Elements - <span @class($titleClesses ?? [])>{{ $title }}</span></h1>
        <nav>
            <ul class="app-cmp-links">            
                <li>
                    <a href="{{ route('example-01.form') }}">Example 01</a>
                </li>
                 <li>
                    <a href="{{ route('area.area') }}">Area</a>
                </li>
                <li>
                    <a href="{{ route('mul.mul') }}">Mul Tab</a>
                </li>
                <li>
                    <a href="{{ route('payment.form') }}">Payment</a>
                </li>
            </ul>
        </nav>
    </header>

    <div id="app-cmp-main-content">
        @yield('content')
    </div>

    <footer id="app-cmp-main-footer">
        &#xA9; Copyright Week-05, Pachara's UI Elements.
    </footer>
</body>

</html>