@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <h1>Admin area</h1>
    <p>Only users with the <strong>admin</strong> role can see this page. Promote or demote users below.
       The change applies on that user's next page load.</p>

    {{-- Validation errors from updateRole() (only happens if someone tampers with the hidden field) --}}
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Created at</th><th>Flagged</th><th></th></tr>
        </thead>
        <tbody>
            {{-- @foreach is a plain loop over the $users passed by AdminController@index --}}
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span @class(['badge', 'badge-admin' => $user->isAdmin()])>{{ $user->role }}</span></td>
                    <td>{{ $user->created_at }}</td>
                    {{-- set to true by the users:flag-old command / scheduler --}}
                    <td>{{ $user->is_flagged ? 'yes' : 'no' }}</td>
                    <td>
                        @if ($user->is(auth()->user()))
                            <em>(you)</em>
                        @else
                            <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                @csrf
                                {{-- HTML forms only do GET/POST; @method('PATCH') adds a hidden
                                     _method field so Laravel treats this POST as a PATCH. --}}
                                @method('PATCH')
                                <input type="hidden" name="role" value="{{ $user->isAdmin() ? 'user' : 'admin' }}">
                                <button type="submit" class="small">
                                    {{ $user->isAdmin() ? 'Make user' : 'Make admin' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
