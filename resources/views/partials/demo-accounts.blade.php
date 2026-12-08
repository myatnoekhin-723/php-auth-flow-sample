{{-- A "partial": a reusable piece of view, included with @include('partials.demo-accounts').
     Demo accounts created by database/seeders/DatabaseSeeder.php. Only for this learning app:
     never show real passwords on a page. --}}
<h2>Demo accounts</h2>
<table>
    <thead><tr><th>Email</th><th>Password</th><th>Role</th></tr></thead>
    <tbody>
        <tr><td>admin@example.com</td><td>password</td><td><span class="badge badge-admin">admin</span></td></tr>
        <tr><td>user@example.com</td><td>password</td><td><span class="badge">user</span></td></tr>
    </tbody>
</table>
<p class="muted">Log in as the admin and open <strong>Admin</strong> in the navbar to see every user and change roles.</p>
