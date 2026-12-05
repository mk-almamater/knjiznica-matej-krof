@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')
    <h1>Nova knjiga</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        @include('books._form')

        <div class="actions">
            <button type="submit">Shrani</button>
            <a href="{{ route('books.index') }}">Prekliči</a>
        </div>
    </form>
@endsection