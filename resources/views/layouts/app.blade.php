<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STALLUM')</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    @if (session('success'))
        <div class="flash flash-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="flash flash-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="page">
        @yield('content')
    </div>
</body>
</html>
