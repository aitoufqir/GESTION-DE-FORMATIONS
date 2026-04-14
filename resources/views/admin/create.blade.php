<h2>Create User</h2>

<form method="POST" action="/admin/users">
@csrf

<input name="name" placeholder="Name"><br>
<input name="email"><br>
<input name="password"><br>

<select name="role">
@foreach($roles as $role)
<option value="{{ $role->name }}">{{ $role->name }}</option>
@endforeach
</select>

<button>Create</button>
</form>