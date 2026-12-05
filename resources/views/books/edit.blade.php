@extends('layouts.app')

@section('title', 'Uredi knjigo')

@section('content')
    <h1>Uredi knjigo: {{ $book->title }}</h1>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        @include('books._form')

        <div class="actions">
            <button type="submit">Shrani spremembe</button>
            <a href="{{ route('books.show', $book) }}">Prekliči</a>
        </div>
    </form>
@endsection