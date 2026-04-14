<style>
body {
    font-family: Arial;
    background: #f5f5f5;
}

/* animation */
.card {
    background: white;
    padding: 10px;
    margin: 10px;
    border-radius: 10px;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.03);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.btn {
    background: pink;
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
}
</style>

<h2>Users</h2>

<a href="/admin/users/create" class="btn">Add User</a>

@foreach($users as $user)
<div class="card">
    {{ $user->name }} - {{ $user->email }}

    <a href="/admin/users/{{ $user->id }}/edit">Edit</a>

    <form method="POST" action="/admin/users/{{ $user->id }}">
        @csrf
        @method('DELETE')
        <button class="btn">Delete</button>
    </form>
</div>
@endforeach