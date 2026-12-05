@extends('layouts.app')

@section('title', 'Nov avtor')

@section('content')
    <h1>Nov avtor</h1>

    <form action="{{ route('authors.store') }}" method="POST">
        @csrf
        @include('authors._form')

        <div class="actions">
            <button type="submit">Shrani</button>
            <a href="{{ route('authors.index') }}">Prekliči</a>
        </div>
    </form>
@endsection