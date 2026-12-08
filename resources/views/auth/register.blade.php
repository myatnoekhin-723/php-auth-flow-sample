@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>

    <form method="POST" action="{{ route('register') }}">
        {{-- Hidden _token field. Without it Laravel rejects the POST with "419 Page Expired". --}}
        @csrf

        <label for="name">Name</label>
        {{-- old('name') refills the field after a validation error --}}
        <input id="name" name="name" type="text" value="{{ old('name') }}" @class(['invalid' => $errors->has('name')])>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" @class(['invalid' => $errors->has('email')])>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" @class(['invalid' => $errors->has('password')])>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        {{-- The "confirmed" rule looks for a field named <field>_confirmation --}}
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password">

        <button type="submit" class="primary">Create account</button>
    </form>
@endsection
