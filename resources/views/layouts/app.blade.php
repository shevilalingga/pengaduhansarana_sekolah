<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Pengaduan Sarana Sekolah')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f9; color: #333; }
        .container { max-width: 640px; margin: 40px auto; padding: 24px; background: #fff; box-shadow: 0 8px 24px rgba(0,0,0,.08); border-radius: 10px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .header a { color: #2c7be5; text-decoration: none; margin-left: 16px; }
        .button { display: inline-block; padding: 10px 16px; background: #2c7be5; color: #fff; border-radius: 6px; text-decoration: none; }
        .button-secondary { background: #6c757d; }
        form input, form button { width: 100%; padding: 10px 12px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc; }
        form button { background: #2c7be5; color: white; border: none; cursor: pointer; }
        .error { color: #b02a37; font-size: 0.95rem; }
        .alert { background: #fff3cd; color: #664d03; border: 1px solid #ffecb5; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <strong>Pengaduan Sarana Sekolah</strong>
            </div>
            <div>
                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="button button-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}"></a>
                    <a href="{{ route('register') }}"></a>
                @endauth
            </div>
        </div>

        @yield('content')
    </div>
</body>
</html>