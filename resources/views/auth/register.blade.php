<h2>Register</h2>

<form method="POST" action="/register">
@csrf
Name: <input type="text" name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br>
Confirm Password: <input type="password" name="password_confirmation" required><br><br>
<button>Register</button>
</form>

<br>
<a href="/login">Already have account? Login</a>