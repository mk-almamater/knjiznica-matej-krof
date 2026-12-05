<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <style>
        .flash {
            padding: 1rem;
            border-left: 4px solid var(--pico-ins-color);
            background: var(--pico-card-background-color);
        }
        .inline-form {
            display: inline;
        }
        .actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            margin-bottom: var(--pico-spacing);
        }
        .actions form,
        .actions button,
        .actions [role="button"] {
            margin: 0;
        }
        .actions h1 {
            margin: 0;
            margin-right: auto;
        }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>Knjižnica</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('books.index') }}">Knjige</a></li>
                <li><a href="{{ route('authors.index') }}">Avtorji</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <article class="flash">{{ session('success') }}</article>
        @endif

        @yield('content')
    </main>
</body>
</html>