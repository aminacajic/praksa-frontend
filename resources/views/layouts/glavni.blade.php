<!DOCTYPE html>
<html lang="bs">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $naslov ?? 'BH Sport' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: #333;
            color: #fff;
            padding: 15px;
        }

        nav a {
            color: #fff;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 20px;
            flex: 1;
        }

        footer {
            background: #222;
            color: #bbb;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <header>
        <nav>
            <a href="/">Početna</a>
            <a href="/o-nama">O nama</a>
            <a href="/kontakt">Kontakt</a>
        </nav>
    </header>

    <main>
        @yield('sadrzaj')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} BH Sport, Bosna i Hercegovina. Sva prava zadržana.</p>
    </footer>

</body>

</html>