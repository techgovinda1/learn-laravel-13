@extends('layouts.app')

@section('title', 'Admin dashboard')

@section('content')
    <h2>Admin dashboard</h2>
    <a href="{{ route('admin.reports') }}">Reports</a>
@endsection
