<h2>Login</h2>

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/login">
@csrf
Email: <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br>
<button>Login</button>
</form>

<br>
<a href="/register">New user? Register</a>