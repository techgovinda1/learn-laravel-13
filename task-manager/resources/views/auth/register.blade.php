@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h2>Register</h2>

    <form class="task-form" action="{{ route('register.store') }}" method="POST">
        @csrf
        @include('auth.fields', ['registering' => true])
        <button type="submit">Create Account</button>
    </form>
@endsection
