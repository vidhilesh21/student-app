<!DOCTYPE html>
<html>
<head><title>Edit Todo</title></head>
<body style="font-family:Arial;padding:20px">
<h2>Edit Todo</h2>
<form action="{{ route('todos.update', $todo->id) }}" method="POST">
@csrf @method('PUT')
<input type="text" name="title" value="{{ $todo->title }}" required style="padding:10px;width:300px">
<br><br>
<button type="submit" style="background:blue;color:white;padding:10px 20px;border:none">Update</button>
<a href="{{ route('todos.index') }}">Back</a>
</form>
</body>
</html>