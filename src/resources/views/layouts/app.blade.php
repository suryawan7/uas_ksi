<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Klub & Karyawan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <style>
        body { padding: 2rem; }
        nav { margin-bottom: 2rem; }
    </style>
</head>
<body>
    <main class="container">
        <nav>
            <ul>
                <li><strong>Manajemen</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('clubs.index') }}">Klub-Pemain</a></li>
                <li><a href="{{ route('karyawans.index') }}">Karyawan</a></li>
                <li><a href="{{ route('gajis.index') }}">Gaji</a></li>
            </ul>
        </nav>

        @if ($message = Session::get('success'))
            <article style="background-color: #4caf50; color: white;">
                {{ $message }}
            </article>
        @endif

        @yield('content')
    </main>
</body>
</html>
