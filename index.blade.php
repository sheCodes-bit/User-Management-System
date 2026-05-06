<form method="GET">
<input type="text" name="email" placeholder="Search Email">
<button>Search</button>
</form>

<a href="/create">Add User</a>

<table border="1">
@foreach($users as $u)
<tr>
<td>{{ $u->name }}</td>
<td>{{ $u->email }}</td>
<td>{{ $u->cnic }}</td>
<td>{{ $u->telephone }}</td>
<td>{{ $u->comments }}</td>
<td><img src="uploads/{{ $u->photo }}" width="50"></td>
<td>
<a href="/edit/{{ $u->id }}">Edit</a>
<a href="/delete/{{ $u->id }}">Delete</a>
</td>
</tr>
@endforeach
</table>