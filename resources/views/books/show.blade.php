@extends('layouts.app')

@section('title', $book->title)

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
    <hgroup>
        <h1>{{ $book->title }}</h1>
        @if ($book->subtitle)
            <p>{{ $book->subtitle }}</p>
        @endif
    </hgroup>

    <article>
        <p>
            <strong>Avtor:</strong>
            @if ($book->author)
                <a href="{{ route('authors.show', $book->author) }}">
                    {{ $book->author->first_name }} {{ $book->author->last_name }}
                </a>
            @else
                avtor ni več na voljo
            @endif
        </p>
        <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p><strong>Jezik:</strong> {{ $languages[$book->language] ?? $book->language }}</p>
        <p><strong>Število strani:</strong> {{ $book->pages }}</p>
        <p><strong>Število izvodov:</strong> {{ $book->copies }}</p>
        <p><strong>Opomba o stanju:</strong> {{ $book->note ?? '–' }}</p>
        <p><strong>Na voljo za izposojo:</strong> {{ $book->is_available ? 'da' : 'ne' }}</p>
        <p><strong>Datum izida:</strong> {{ $book->published_at?->format('d. m. Y H:i') ?? '–' }}</p>
    </article>

    <div class="actions">
        <a href="{{ route('books.edit', $book) }}" role="button">Uredi</a>

        <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline-form"
              onsubmit="return confirm('Ali res želite izbrisati to knjigo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>

        <a href="{{ route('books.index') }}">Nazaj na seznam</a>
    </div>
@endsection