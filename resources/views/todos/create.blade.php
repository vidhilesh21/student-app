<!DOCTYPE html>
<html>
<head><title>Add Todo</title></head>
<body style="font-family:Arial;padding:20px">
<h2>Add New Todo</h2>
<form action="{{ route('todos.store') }}" method="POST">
@csrf
<input type="text" name="title" placeholder="Enter todo..." required style="padding:10px;width:300px">
<br><br>
<button type="submit" style="background:green;color:white;padding:10px 20px;border:none">Save</button>
<a href="{{ route('todos.index') }}">Back</a>
</form>
</body>
</html>