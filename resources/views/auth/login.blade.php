@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" @class(['invalid' => $errors->has('email')]) autofocus>
        {{-- Also shows "These credentials do not match our records." for a wrong password --}}
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" @class(['invalid' => $errors->has('password')])>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="primary">Log in</button>
    </form>

    <p>No account yet? <a href="{{ route('register') }}">Register</a> (new accounts get the <strong>user</strong> role).</p>

    @include('partials.demo-accounts')
@endsection
