<h1>Add Student</h1>

@if($errors->any())
@foreach($errors->all() as $e)
<p style="color:red">{{ $e }}</p>
@endforeach
@endif

<form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
@csrf
Name: <input type="text" name="name" value="{{ old('name') }}"><br><br>
Email: <input type="email" name="email" value="{{ old('email') }}"><br><br>
Phone: <input type="text" name="phone" value="{{ old('phone') }}"><br><br>
Course: <input type="text" name="course" value="{{ old('course') }}"><br><br>
Photo: <input type="file" name="photo"><br><br>
<button>Add</button>
</form>
<br>
<a href="{{ route('students.index') }}">Back</a>