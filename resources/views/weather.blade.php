<!DOCTYPE html>
<html>
<head>
<title>Live Weather</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:600px">
<h2 class="text-center mb-4">🌦️ Live Weather</h2>

<form method="GET" action="/weather" class="d-flex gap-2 mb-4">
<input type="text" name="city" value="{{ $city }}" class="form-control" placeholder="Enter city - e.g. Mumbai" required>
<button class="btn btn-primary">Search</button>
</form>

@if($error)
<div class="alert alert-danger">{{ $error }}</div>
@endif

@if($weather)
<div class="card text-center shadow p-4">
<h3>{{ $weather['city'] }}</h3>
<h1 class="display-3">{{ $weather['temp'] }}°C</h1>
<p>Feels like {{ $weather['feels'] }}°C</p>
<p>💧 Humidity: {{ $weather['humidity'] }}% | 💨 Wind: {{ $weather['wind'] }} km/h</p>
<p class="text-muted">Live data from Open-Meteo API</p>
</div>
@endif

<a href="/students" class="btn btn-link d-block mt-3">Back to Students</a>
</div>
</body>
</html>