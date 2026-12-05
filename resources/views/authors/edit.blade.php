@extends('layouts.app')

@section('title', 'Uredi avtorja')

@section('content')
    <h1>Uredi avtorja: {{ $author->first_name }} {{ $author->last_name }}</h1>

    <form action="{{ route('authors.update', $author) }}" method="POST">
        @csrf
        @method('PUT')
        @include('authors._form')

        <div class="actions">
            <button type="submit">Shrani spremembe</button>
            <a href="{{ route('authors.show', $author) }}">Prekliči</a>
        </div>
    </form>
@endsection