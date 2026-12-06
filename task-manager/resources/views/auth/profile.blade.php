@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <h2>Profile</h2>
    <dl>
        <dt>Name</dt>
        <dd>{{ $user->name }}</dd>
        <dt>Email</dt>
        <dd>{{ $user->email }}</dd>
        <dt>User ID</dt>
        <dd>{{ $user->id }}</dd>
    </dl>
@endsection
