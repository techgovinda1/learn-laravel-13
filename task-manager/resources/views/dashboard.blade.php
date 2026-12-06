@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Dashboard</h2>
    <a href="{{ route('my-tasks') }}">View the task list</a>
@endsection
