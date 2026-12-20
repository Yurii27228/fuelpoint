
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | FuelPoint</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <div class="container nav">
            <a href="{{ route('home') }}" class="logo">Fuel<span>Point</span></a>
            <nav>
                <a href="{{ route('home') }}">Головна</a>
                <a href="{{ route('fuel') }}">Пальне</a>
                <a href="{{ route('services') }}">Послуги</a>
                <a href="{{ route('contacts') }}">Контакти</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} FuelPoint. Автомобільна заправна станція.</p>
        </div>
    </footer>
</body>
</html>
