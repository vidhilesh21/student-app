<h1>Edit Student</h1>

<form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

Name: <input type="text" name="name" value="{{ $student->name }}">
<br><br>

Email: <input type="email" name="email" value="{{ $student->email }}">
<br><br>

Phone: <input type="text" name="phone" value="{{ $student->phone }}">
<br><br>

Course: <input type="text" name="course" value="{{ $student->course }}">
<br><br>

Photo: <input type="file" name="photo">
<br>
@if($student->photo)
<img src="{{ asset('storage/' . $student->photo) }}" width="80">
@endif
<br><br>

<button>Update</button>
</form>