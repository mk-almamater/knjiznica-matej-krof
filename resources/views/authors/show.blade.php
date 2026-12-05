@extends('layouts.app')

@section('title', $author->first_name . ' ' . $author->last_name)

@section('content')
    <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>

    <article>
        <p><strong>E-naslov:</strong> {{ $author->email ?? '–' }}</p>
        <p><strong>Letnica rojstva:</strong> {{ $author->birth_year ?? '–' }}</p>
        <p><strong>Aktiven:</strong> {{ $author->is_active ? 'da' : 'ne' }}</p>
        <p><strong>Biografija:</strong></p>
        <p>{{ $author->bio ?? 'Biografija ni vpisana.' }}</p>
    </article>

    <h2>Knjige</h2>
    @if ($author->books->isEmpty())
        <p>Avtor nima nobene knjige.</p>
    @else
        <ul>
            @foreach ($author->books as $book)
                <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
            @endforeach
        </ul>
    @endif

    <div class="actions">
        <a href="{{ route('authors.edit', $author) }}" role="button">Uredi</a>

        <form action="{{ route('authors.destroy', $author) }}" method="POST" class="inline-form"
              onsubmit="return confirm('Ali res želite izbrisati tega avtorja?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>

        <a href="{{ route('authors.index') }}">Nazaj na seznam</a>
    </div>
@endsection