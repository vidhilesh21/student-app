<h1>Edit Student</h1>

@if($errors->any())
@foreach($errors->all() as $e)
<p style="color:red">{{ $e }}</p>
@endforeach
@endif

<form method="POST" action="{{ route('students.update', $student->id) }}">
@csrf @method('PUT')
Name: <input type="text" name="name" value="{{ $student->name }}"><br><br>
Email: <input type="email" name="email" value="{{ $student->email }}"><br><br>
Phone: <input type="text" name="phone" value="{{ $student->phone }}"><br><br>
Course: <input type="text" name="course" value="{{ $student->course }}"><br><br>
<button>Update</button>
</form>
<br>
<a href="{{ route('students.index') }}">Back</a>
