@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <h1>Welcome to Auth Playground</h1>
    <p>A tiny app for learning Laravel authentication and authorization.</p>

    @guest
        <p><a href="{{ route('login') }}">Login</a> or <a href="{{ route('register') }}">Register</a> to continue.</p>
    @else
        <p>You are logged in. Go to <a href="{{ route('home') }}">your home page</a>.</p>
    @endguest

    <h2>How roles work</h2>
    <table>
        <thead><tr><th>Role</th><th>How you get it</th><th>What you can open</th></tr></thead>
        <tbody>
            <tr>
                <td><span class="badge">user</span></td>
                <td>Every new registration</td>
                <td>/home</td>
            </tr>
            <tr>
                <td><span class="badge badge-admin">admin</span></td>
                <td>Seeded account, or promoted by another admin</td>
                <td>/home + /admin (user list, change roles)</td>
            </tr>
        </tbody>
    </table>

    @include('partials.demo-accounts')
@endsection
