@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- {{ }} escapes HTML automatically (like th:text), so a name like <script> is harmless --}}
    <h1>Hello, {{ auth()->user()->name }}</h1>

    <h2>Your account</h2>
    <ul>
        <li>Email: <strong>{{ auth()->user()->email }}</strong></li>
        <li>Role: <span @class(['badge', 'badge-admin' => auth()->user()->isAdmin()])>{{ auth()->user()->role }}</span></li>
        {{-- diffForHumans() turns a date into "3 minutes ago" --}}
        <li>Member since: {{ auth()->user()->created_at->diffForHumans() }}</li>
    </ul>

    <h2>What you can open</h2>
    <ul>
        <li>&#10003; <a href="{{ url('/') }}">Welcome page</a> (public: no middleware)</li>
        <li>&#10003; This page, /home (needs the <code>auth</code> middleware: you are logged in)</li>
        @can('access-admin')
            <li>&#10003; <a href="{{ route('admin') }}">Admin area</a> (needs <code>auth</code> + <code>admin</code>: you are an admin)</li>
        @else
            <li>&#10007; <a href="{{ route('admin') }}">Admin area</a> (you are not an admin, so you'll see the 403 page; try it)</li>
        @endcan
        <li>&#10007; /login and /register (the <code>guest</code> middleware sends you back here while you are logged in)</li>
    </ul>

    @cannot('access-admin')
        <h2>Why can't I see the user list?</h2>
        <p>
            You have the <strong>user</strong> role, which every new registration gets.
            Only an <strong>admin</strong> can see all users and change roles, on the Admin page.
            To become admin, an admin must click <em>Make admin</em> next to your name there
            (try logging in as <strong>admin@example.com</strong> / <strong>password</strong>).
        </p>
    @endcannot

    <h2>How this request was handled</h2>
    <p class="muted">
        Your browser sent the session cookie &rarr; Laravel loaded user #{{ auth()->id() }} from the database
        &rarr; the <code>auth</code> middleware let you through &rarr; this view was rendered.
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="primary">Logout</button>
    </form>
@endsection
