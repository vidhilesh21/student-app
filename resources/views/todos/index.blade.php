<!DOCTYPE html>
<html>
<head>
<title>My Todos</title>
<style>
body{font-family:Arial;background:#f4f4f4;padding:20px}
.container{max-width:600px;margin:auto;background:white;padding:20px;border-radius:10px}
.todo{display:flex;justify-content:space-between;padding:10px;border-bottom:1px solid #ddd}
.done{text-decoration:line-through;color:gray}
.btn{padding:5px 10px;border:none;border-radius:5px;cursor:pointer}
.add{background:green;color:white;text-decoration:none;padding:8px 15px;border-radius:5px}
</style>
</head>
<body>
<div class="container">
<h2>My Todo List ✅</h2>
<a class="add" href="{{ route('todos.create') }}">+ Add Todo</a>
<br><br>
@foreach($todos as $todo)
<div class="todo">
<span class="{{ $todo->completed ? 'done' : '' }}">{{ $todo->title }}</span>
<div>
<form action="{{ route('todos.toggle', $todo->id) }}" method="POST" style="display:inline">
@csrf
<button class="btn">✔️</button>
</form>
<a href="{{ route('todos.edit', $todo->id) }}">✏️</a>
<form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="display:inline">
@csrf @method('DELETE')
<button class="btn">🗑️</button>
</form>
</div>
</div>
@endforeach
</div>
</body>
</html>