<form method="POST" action="{{ route('logout') }}" style="display:inline; float:right;">
    @csrf
    <button type="submit">Logout</button>
</form>
<h1>Students</h1>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="GET" action="{{ route('students.index') }}">
<input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name / email / course">
<button>Search</button>
</form>
<br>

<a href="{{ route('students.create') }}">+ Add Student</a>
<a href="{{ route('students.export') }}" style="background:green; color:white; padding:8px 12px; text-decoration:none; border-radius:4px;">Export CSV</a>
<br><br>

<table border="1" cellpadding="10">
<tr><th>Photo</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Action</th></tr>
@foreach($students as $s)
<tr>
<td>
    @if($s->photo)
        <img src="{{ asset('storage/' . $s->photo) }}" alt="Photo" width="100">
    @endif
</td>
<td>{{ $s->name }}</td>
<td>{{ $s->email }}</td>
<td>{{ $s->phone }}</td>
<td>{{ $s->course }}</td>
<td>
<a href="{{ route('students.edit', $s->id) }}">Edit</a>
<form method="POST" action="{{ route('students.destroy', $s->id) }}" style="display:inline" onsubmit="return confirm('Delete?')">
@csrf @method('DELETE')
<button>Delete</button>
</form>
</td>
</tr>
@endforeach
</table>

@if($students->count() == 0)
<p>No students found.</p>
@endif