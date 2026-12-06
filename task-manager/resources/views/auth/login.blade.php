@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <h2>Log In</h2>

    <form class="task-form" action="{{ route('login.store') }}" method="POST">
        @csrf
        @include('auth.fields', ['registering' => false])
        <button type="submit">Log In</button>
    </form>
@endsection
