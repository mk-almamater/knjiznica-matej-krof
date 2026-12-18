<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%234f46e5'/%3E%3Cpath fill='%23fff' transform='translate(3 3) scale(.75)' d='M12 6.6C10.3 5.3 7.9 4.6 5 4.6c-1 0-2 .1-3 .3v13.6c1-.2 2-.3 3-.3 2.9 0 5.3.7 7 2 1.7-1.3 4.1-2 7-2 1 0 2 .1 3 .3V4.9c-1-.2-2-.3-3-.3-2.9 0-5.3.7-7 2z'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.indigo.min.css">
    <style>
        header.container {
            border-bottom: 1px solid var(--pico-muted-border-color);
            margin-bottom: var(--pico-spacing);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            color: inherit;
            text-decoration: none;
            font-size: 1.15rem;
        }
        .brand:hover {
            text-decoration: none;
        }
        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 0.6rem;
            background: linear-gradient(135deg, #6366f1, #7c3aed);
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.35);
        }
        .brand strong {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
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
                <li>
                    <a href="{{ route('books.index') }}" class="brand">
                        <span class="brand-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#fff" d="M12 6.6C10.3 5.3 7.9 4.6 5 4.6c-1 0-2 .1-3 .3v13.6c1-.2 2-.3 3-.3 2.9 0 5.3.7 7 2 1.7-1.3 4.1-2 7-2 1 0 2 .1 3 .3V4.9c-1-.2-2-.3-3-.3-2.9 0-5.3.7-7 2z"/>
                                <path d="M12 6.6v13.6" stroke="#4f46e5" stroke-width="1.4"/>
                                <path d="M5 8.5c1.6 0 3 .3 4.2.8M5 11.5c1.6 0 3 .3 4.2.8M19 8.5c-1.6 0-3 .3-4.2.8M19 11.5c-1.6 0-3 .3-4.2.8" stroke="#a5b4fc" stroke-width="1.2" stroke-linecap="round" fill="none"/>
                            </svg>
                        </span>
                        <strong>Knjižnica</strong> - Matej Krof
                    </a>
                </li>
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