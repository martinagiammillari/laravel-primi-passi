<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Martina @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; margin: 0; background: #fdf2f0; color: #333; }
        header { background: #f05340; padding: 1.2rem; display: flex; justify-content: space-around; align-items: center; }
        nav a { color: white; text-decoration: none; font-weight: bold; margin: 0 15px; border-bottom: 2px solid transparent; transition: 0.3s; }
        nav a:hover { border-bottom: 2px solid white; }
        .container { text-align: center; padding: 3rem; }
        .btn-laravel { background: #f05340; color: white; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: bold; display: inline-block; transition: transform 0.2s; border: none; cursor: pointer; }
        .btn-laravel:hover { transform: scale(1.05); background: #d94432; }
        .faq-box { background: white; padding: 20px; border-radius: 10px; margin: 10px auto; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: left; }
    </style>
</head>
<body>

    <header>
        <div style="color: white; font-weight: bold; font-size: 1.2rem;">Martina Log</div>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('faq') }}">FAQ</a>
        </nav>
    </header>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>