@extends('layouts.app')

@section('content')
    <h2>My Feed</h2>
    <p>Welcome to your personal feed, {{ Auth::user()->display_name }}!</p>
    <p>This is a placeholder for the feed content.</p>
@endsection
