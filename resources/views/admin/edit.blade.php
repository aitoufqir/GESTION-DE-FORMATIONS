<h2>Edit User</h2>

<form method="POST" action="/admin/users/{{ $user->id }}">
@csrf
@method('PUT')

<input name="name" value="{{ $user->name }}"><br>
<input name="email" value="{{ $user->email }}"><br>

<select name="role">
@foreach($roles as $role)
<option value="{{ $role->name }}" {{ $user->hasRole($role->name)?'selected':'' }}>
{{ $role->name }}
</option>
@endforeach
</select>

<button>Update</button>
</form>