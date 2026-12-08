{{-- Laravel renders errors/<status>.blade.php automatically for abort(403) or a denied Gate. --}}
@extends('layouts.app')

@section('title', 'Forbidden')

@section('content')
    <h1>403 - Forbidden</h1>
    <p>You are not allowed to see this.</p>

    @auth
        <p class="muted">
            You are logged in as <strong>{{ auth()->user()->email }}</strong> with the
            <strong>{{ auth()->user()->role }}</strong> role. This page needs the <strong>admin</strong> role.
            An admin can promote you from the Admin page.
        </p>
    @endauth

    <p><a href="{{ url('/home') }}">Back to your home page</a></p>
@endsection
