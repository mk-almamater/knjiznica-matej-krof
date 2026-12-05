@extends('layouts.app')

@section('title', 'Knjige')

@php
    $languages = [
        'sl' => 'slovenščina',
        'hr' => 'hrvaščina',
        'en' => 'angleščina',
        'de' => 'nemščina',
        'it' => 'italijanščina',
    ];
@endphp

@section('content')
    <div class="actions">
        <h1>Knjige</h1>
        <a href="{{ route('books.create') }}" role="button">Nova knjiga</a>
    </div>

    <form action="{{ route('books.index') }}" method="GET" role="search">
        <input type="search" name="search" placeholder="Išči po naslovu"
               value="{{ request('search') }}">
        <input type="submit" value="Išči">
    </form>

    @if (request()->filled('search'))
        <p>
            Rezultati za »{{ request('search') }}«.
            <a href="{{ route('books.index') }}">Prikaži vse knjige</a>
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Naslov</th>
                <th>Avtor</th>
                <th>Jezik</th>
                <th>Strani</th>
                <th>Izvodi</th>
                <th>Na voljo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>
                        @if ($book->author)
                            {{ $book->author->first_name }} {{ $book->author->last_name }}
                        @else
                            –
                        @endif
                    </td>
                    <td>{{ $languages[$book->language] ?? $book->language }}</td>
                    <td>{{ $book->pages }}</td>
                    <td>{{ $book->copies }}</td>
                    <td>{{ $book->is_available ? 'da' : 'ne' }}</td>
                    <td><a href="{{ route('books.edit', $book) }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        @if (request()->filled('search'))
                            Nobena knjiga ne ustreza iskanju.
                        @else
                            Ni še nobene knjige.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav class="actions">
        @if ($books->previousPageUrl())
            <a href="{{ $books->previousPageUrl() }}">« Prejšnja</a>
        @endif

        <span>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</span>

        @if ($books->nextPageUrl())
            <a href="{{ $books->nextPageUrl() }}">Naslednja »</a>
        @endif
    </nav>
@endsection